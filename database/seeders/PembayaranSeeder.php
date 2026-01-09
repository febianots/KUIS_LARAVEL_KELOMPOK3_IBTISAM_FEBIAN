<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Pembayaran::create([
            'kontrak_sewa_id' => 1,
            'tanggal_pembayaran' => '2024-01-05',
            'jumlah_pembayaran' => 1500000,
            'status' => 'lunas',
        ]);
        
    }
}