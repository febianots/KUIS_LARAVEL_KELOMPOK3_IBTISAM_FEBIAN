<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// TODO: Import models yang dibutuhkan (Kamar, Penyewa, KontrakSewa, Pembayaran)
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\KontrakSewa;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        // TODO: Hitung statistik untuk dashboard:
        // - Total kamar
        // - Jumlah kamar tersedia
        // - Jumlah kamar terisi
        // - Total pendapatan bulan ini (gunakan whereMonth untuk filter)
        // - Jumlah pembayaran tertunggak
        $totalKamar = \App\Models\Kamar::count();
        $kamarTersedia = \App\Models\Kamar::where('status', 'tersedia')->count();
        $kamarTerisi = \App\Models\Kamar::where('status', 'terisi')->count();
        $totalPendapatanBulanIni = \App\Models\Pembayaran::whereMonth('tanggal_pembayaran', now()->month)->sum('jumlah_pembayaran');
        $pembayaranTertunggak = \App\Models\Pembayaran::where('status', 'belum lunas')->count();

        // TODO: Return view 'dashboard' dengan data statistik
        // BONUS: Tambahkan data untuk chart/grafik
        

        return view('dashboard.index', compact(
            'totalKamar',
            'kamarTersedia',
            'kamarTerisi',
            'totalPendapatanBulanIni',
            'pembayaranTertunggak'
        ));

    }
    



}
