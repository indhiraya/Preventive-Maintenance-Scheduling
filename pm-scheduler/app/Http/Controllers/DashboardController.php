<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HistoryMaintenance;
use App\Models\NextPm;
use App\Http\Controllers\NextPmController;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlat = HistoryMaintenance::distinct('EQUIP_NO')->count();

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $jadwalMingguIni = NextPm::whereBetween('NEXT_PM_DATE', [$startOfWeek, $endOfWeek])->count();

        $monthlySchedules = NextPm::whereMonth('NEXT_PM_DATE', now()->month)
            ->whereYear('NEXT_PM_DATE', now()->year)
            ->orderBy('NEXT_PM_DATE', 'asc')
            ->get();

        $totalHistory = HistoryMaintenance::count();

        return view('dashboard', compact(
            'totalAlat',
            'jadwalMingguIni',
            'monthlySchedules',
            'totalHistory'
        ));
    }

    public function runPythonScript()
    {
        set_time_limit(600); 

        try {
            $python = "C:\\Users\\HP\\AppData\\Local\\Programs\\Python\\Python312\\python.exe";
            $script = base_path("weibull.py");

            if (!file_exists($script)) {
                return back()->with('error', 'File script weibull.py tidak ditemukan.');
            }

            $command = "cmd /c \"\"$python\" \"$script\"\"";
            $output = shell_exec($command . " 2>&1");

            if (is_null($output) || empty(trim($output))) {
                return back()->with('error', 'Gagal menjalankan Python: Tidak ada output.');
            }

            if (str_contains(strtolower($output), 'error') || str_contains(strtolower($output), 'traceback')) {
                return back()->with('error', 'Python Error:<br>' . nl2br($output));
            }

            try {
                $nextPmController = new NextPmController();
                $nextPmController->generateNextPmDates();

                $countJadwal = NextPm::count();

                return redirect()->route('maintenance.show')->with('success', 
                    "<b>Analisis Weibull Berhasil!</b><br>" .
                    "Sistem telah memperbarui <b>$countJadwal</b> jadwal berdasarkan data terbaru.<br><br>" .
                    "<b>Log Python:</b><br>" . nl2br($output)
                );

            } catch (\Exception $e) {
                Log::error("Laravel Sync Error: " . $e->getMessage());
                return redirect()->route('maintenance.show')
                    ->with('success', 'Analisis Weibull Selesai (Python Berhasil)')
                    ->with('error', 'Namun Gagal Sinkronisasi Jadwal: ' . $e->getMessage());
            }

        } catch (\Exception $e) {
            Log::error("DashboardController Error: " . $e->getMessage());
            return back()->with('error', 'Sistem Terganggu: ' . $e->getMessage());
        }
    }
}