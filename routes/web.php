<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ManagementController;
use Illuminate\Support\Facades\Route;
use App\Models\Visit;
use Carbon\Carbon;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $stats = [
        'total_tamu_hari_ini' => Visit::whereDate('check_in', Carbon::today())->count(),
        'tamu_aktif' => Visit::whereNull('check_out')->count(),
        'total_kunjungan_minggu_ini' => Visit::whereBetween('check_in', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
    ];

    $chartData = [];
    $chartLabels = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::today()->subDays($i);
        $chartLabels[] = $date->format('d M');
        $chartData[] = Visit::whereDate('check_in', $date)->count();
    }

    return view('dashboard', compact('stats', 'chartLabels', 'chartData'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute Gabungan (Export harus bisa diakses selain security jika perlu)
Route::middleware(['auth'])->group(function () {
    // Fitur umum
    Route::get('/export-visits', [VisitorController::class, 'export'])->name('visits.export');
    Route::get('/export-pdf', [VisitorController::class, 'exportPdf'])->name('visits.pdf');
    Route::get('/history', [ManagementController::class, 'index'])->name('management.history');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Khusus Security
    Route::middleware(['role:security'])->group(function () {
        Route::get('/scan', [VisitorController::class, 'index'])->name('scan.index');
        Route::post('/scan/process', [VisitorController::class, 'processOcr'])->name('scan.process');
        Route::post('/visit/store', [VisitorController::class, 'store'])->name('visit.store');
        Route::patch('/visit/{id}/checkout', [VisitorController::class, 'checkout'])->name('visit.checkout');
    });
});

require __DIR__ . '/auth.php';