<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HewanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. HALAMAN UTAMA (Dashboard Hewan)
|--------------------------------------------------------------------------
| Kita namakan kembali 'hewan.index' agar tombol "Kembali" & Controller
| Anda yang lama tetap berfungsi normal tanpa error.
*/
Route::get('/', [HewanController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('hewan.index'); 

/*
|--------------------------------------------------------------------------
| 2. PENANGANAN LOGIN (Redirect Dashboard)
|--------------------------------------------------------------------------
| Karena Laravel Breeze otomatis mencari rute bernama 'dashboard' atau URL
| '/dashboard' setelah login, kita buat rute ini untuk melemparnya
| kembali ke halaman utama ('hewan.index').
*/
Route::get('/dashboard', function () {
    return redirect()->route('hewan.index');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| 3. GRUP RAHASIA (CRUD & Profile)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Hewan (Kecuali index, karena sudah dipakai di paling atas)
    Route::resource('hewan', HewanController::class)->except(['index']);
});

require __DIR__.'/auth.php';