<?php

use Illuminate\Support\Facades\Route;
// TODO: Import controllers yang sudah dibuat
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\KontrakSewaController;
use App\Http\Controllers\PembayaranController;
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\KontrakSewa;
use App\Models\Pembayaran;

Route::get('/kamar', [KamarController::class, 'index']);
Route::get('/penyewa', [PenyewaController::class, 'index']);
Route::get('/kontrak-sewa', [KontrakSewaController::class, 'index']);
Route::get('/pembayaran', [PembayaranController::class, 'index']);



// TODO: Route untuk Dashboard (halaman utama)
Route::get('/dashboard', function () {
    return view('dashboard.index', [
        'total_kamar' => kamar::count(),
        'kamar_tersedia' => kamar::where('status', 'tersedia')->count(),
        'kamar_terisi' => kamar::where('status', 'terisi')->count(),
        'pembayaran_tertunggak' => pembayaran::where('status', 'belum dibayar')->count(),
    ]);
});

// TODO: Resource routes untuk CRUD Kamar
Route::resource('kamar', KamarController::class);



// TODO: Resource routes untuk CRUD Penyewa
Route::resource('penyewa', PenyewaController::class);


// TODO: Resource routes untuk CRUD Kontrak Sewa
Route::resource('kontrak-sewa', KontrakSewaController::class);


// TODO: Resource routes untuk CRUD Pembayaran
Route::resource('pembayaran', PembayaranController::class);

