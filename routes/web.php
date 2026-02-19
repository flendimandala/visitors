<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;
use App\Models\Visit;
use Carbon\Carbon;

// Halaman Depan
Route::get('/', function () {
    return view('welcome');
});

// Dashboard Utama (Logic untuk Role Security & Management)
Route::get('/dashboard', function () {
    $stats = [
        'total_tamu_hari_ini' => Visit::whereDate('check_in', Carbon::today())->count(),
        'tamu_aktif' => Visit::whereNull('check_out')->count(),
        'total_kunjungan_minggu_ini' => Visit::whereBetween('check_in', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
    ];

    // Ambil data tamu aktif untuk tabel monitoring Security di Dashboard
    $activeVisitors = Visit::with('visitor')
        ->whereNull('check_out')
        ->orderBy('check_in', 'desc')
        ->get();

    // Data Grafik untuk Management
    $chartData = [];
    $chartLabels = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::today()->subDays($i);
        $chartLabels[] = $date->format('d M');
        $chartData[] = Visit::whereDate('check_in', $date)->count();
    }

    return view('dashboard', compact('stats', 'chartLabels', 'chartData', 'activeVisitors'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute Terproteksi Login
Route::middleware(['auth'])->group(function () {

    // 1. Fitur Umum & Management
    // Histori Kunjungan & Filter
    Route::get('/history', [VisitorController::class, 'history'])->name('history');

    // Export Data (Management & Admin)
    Route::get('/export-visits', [VisitorController::class, 'export'])->name('visits.export'); // Ubah dari export.csv jadi visits.export
    Route::get('/export-pdf', [VisitorController::class, 'exportPdf'])->name('visits.pdf');

    // 2. Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 3. Khusus Fitur Operasional (Bisa diakses Security)
    // Checkout diletakkan di luar middleware role:security jika Management juga ingin bisa checkout-kan tamu
    Route::patch('/visit/{id}/checkout', [VisitorController::class, 'checkout'])->name('visit.checkout');

    // Fitur yang BENAR-BENAR hanya untuk Security (Scan KTP)
    Route::middleware(['role:security'])->group(function () {
        Route::get('/scan', [VisitorController::class, 'index'])->name('scan.index');
        Route::post('/scan/process', [VisitorController::class, 'processOcr'])->name('scan.process');
        Route::post('/visit/store', [VisitorController::class, 'store'])->name('visit.store');
    });
});

require __DIR__ . '/auth.php';
