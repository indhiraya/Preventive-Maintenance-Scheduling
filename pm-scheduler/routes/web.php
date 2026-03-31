<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MaintenanceController; 
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NextPmController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::post('/run-python-calculation', [DashboardController::class, 'runPythonScript'])->name('maintenance.calculate');

    Route::get('/next-pm', [NextPmController::class, 'index'])->name('next_pm.index');
    
    Route::post('/generate-next-pm', [NextPmController::class, 'generateNextPmDates'])->name('next_pm.generate');

    Route::get('/history-maintenance', [MaintenanceController::class, 'showImportPage'])->name('maintenance.show');
    Route::post('/import-maintenance', [MaintenanceController::class, 'import'])->name('maintenance.import');
    Route::post('/manual-maintenance', [MaintenanceController::class, 'store'])->name('maintenance.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/next-pm', [NextPmController::class, 'index'])->name('next_pm.index');
    Route::delete('/next-pm/{id}', [NextPmController::class, 'destroy'])->name('next_pm.destroy'); 
    
    Route::post('/manual-maintenance/{schedule_id?}', [MaintenanceController::class, 'store'])->name('maintenance.store');

});

require __DIR__.'/auth.php';