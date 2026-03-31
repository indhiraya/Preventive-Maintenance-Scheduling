<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistoryMaintenance;
use App\Imports\HistoryMaintenanceImport;
use App\Models\NextPm;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class MaintenanceController extends Controller
{
    public function showImportPage()
    {
        $data = HistoryMaintenance::orderBy('RAISED_DATE', 'desc')->paginate(15);
        return view('history_maintenance', compact('data'));
    }

    public function store(Request $request, $schedule_id = null)
    {
        $request->validate([
            'EQUIP_NO' => 'required',
            'WORK_ORDER' => 'required',
            'RAISED_DATE' => 'required|date',
        ]);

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
                Log::info("Membersihkan antrean jadwal lama untuk alat: $equipNo");
            }

            DB::commit();

            return redirect()->route('maintenance.show')->with(
                'success',
                "<b>Berhasil!</b> Maintenance alat <b>$equipNo</b> telah dicatat.<br>" .
                "Jadwal lama telah dihapus. Silakan klik <b>Update Jadwal (Weibull)</b> di atas untuk memperbarui estimasi berikutnya."
            );

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal simpan maintenance manual: " . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan data ke History.');
        }
    }

    public function import(Request $request)
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(1200);

        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(
                new HistoryMaintenanceImport,
                $request->file('file')
            );

            return redirect()->route('maintenance.show')
                ->with('success', 'Import data histori berhasil diselesaikan!');

        } catch (\Exception $e) {
            Log::error("Error Import Excel: " . $e->getMessage());

            return back()->with('error', 'Gagal import file: ' . $e->getMessage());
        }
    }
}