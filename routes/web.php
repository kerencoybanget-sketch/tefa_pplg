<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\PeminjamanController;
use App\Models\Pengguna;
use App\Models\Peralatan;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalPengguna' => Pengguna::count(),
        'totalPeralatan' => Peralatan::count(),
        'totalPeminjaman' => Peminjaman::count(),
        'latestPenggunas' => Pengguna::latest()->take(5)->get(),
        'latestPeminjamans' => Peminjaman::with(['pengguna', 'peralatan'])->latest()->take(5)->get(),
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('pengguna', PenggunaController::class);
    Route::resource('peralatan', PeralatanController::class);
    Route::resource('peminjaman', PeminjamanController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';