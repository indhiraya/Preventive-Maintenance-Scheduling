<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistoryMaintenance;
use App\Models\CountingNextPm;
use App\Models\NextPm;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NextPmController extends Controller
{
    public function index(Request $request)
    {
        $query = NextPm::query();
        if ($request->filled('equip_no')) {
            $query->where('EQUIP_NO', 'like', '%' . $request->equip_no . '%');
        }
        $allSchedules = $query->orderBy('NEXT_PM_DATE', 'asc')
            ->paginate(50)
            ->appends($request->query()); 
        $rawLastWo = HistoryMaintenance::select(DB::raw('MAX(CAST(WORK_ORDER AS UNSIGNED)) as max_wo'))
            ->first()
            ->max_wo;

        $lastWo = $rawLastWo ? (int) $rawLastWo : 500000;

        return view('next_pm', compact('allSchedules', 'lastWo'));
    }

    public function destroy($id)
    {
        try {
            $schedule = NextPm::findOrFail($id);
            $schedule->delete();
            return back()->with('success', 'Jadwal berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error("Gagal menghapus jadwal ID $id: " . $e->getMessage());
            return back()->with('error', 'Gagal menghapus jadwal.');
        }
    }

    public function store(Request $request, $schedule_id = null)
    {
        try {
            DB::beginTransaction();

            $history = new HistoryMaintenance();
            $inputData = $request->except(['_token', 'schedule_id']);
            foreach ($inputData as $key => $value) {
                $history->$key = $value;
            }
            $history->save();

            $equipNo = $request->input('EQUIP_NO');
            if ($equipNo) {
                NextPm::where('EQUIP_NO', $equipNo)->delete();
            }

            DB::commit();

            $python = "C:\\Users\\HP\\AppData\\Local\\Programs\\Python\\Python312\\python.exe";
            $script = base_path("weibull.py");
            $command = "cmd /c \"\"$python\" \"$script\"\"";

            shell_exec($command . " 2>&1");

            $this->generateNextPmDates();

            return redirect()->route('next_pm.index')->with(
                'success',
                "<b>Berhasil!</b> Maintenance alat <b>$equipNo</b> dicatat & Jadwal masa depan telah diperbarui otomatis melalui Analisis Weibull."
            );

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal simpan & auto-calculate: " . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan data atau sinkronisasi Weibull.');
        }
    }

    public function generateNextPmDates()
    {
        set_time_limit(600);
        ini_set('memory_limit', '512M');

        try {
            $calculations = CountingNextPm::all();
            $today = Carbon::now()->startOfDay();
            $limitDate = Carbon::now()->addYear();

            NextPm::truncate();

            $dataToInsert = [];

            foreach ($calculations as $calc) {

                $lastHistory = HistoryMaintenance::where('EQUIP_NO', $calc->EQUIP_NO)
                    ->latest('RAISED_DATE')
                    ->first();

                if (!$lastHistory || $calc->sum_next_day <= 0) {
                    continue;
                }

                $interval = (int) $calc->sum_next_day;

                $nextDate = Carbon::parse($lastHistory->RAISED_DATE)->addDays($interval);

                while ($nextDate->lte($limitDate)) {

                    $finalDate = $nextDate->copy();

                    if ($finalDate->lt($today)) {
                        $nextDate->addDays($interval);
                        continue;
                    }

                    $dataToInsert[] = [
                        'EQUIP_NO' => $calc->EQUIP_NO,
                        'NEXT_PM_DATE' => $finalDate->format('Y-m-d'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $nextDate->addDays($interval);

                    if (count($dataToInsert) >= 1000) {
                        NextPm::insert($dataToInsert);
                        $dataToInsert = [];
                    }
                }
            }

            if (!empty($dataToInsert)) {
                NextPm::insert($dataToInsert);
            }

            return true;

        } catch (\Exception $e) {
            Log::error("Gagal Generate Next PM: " . $e->getMessage());
            throw $e;
        }
    }
}