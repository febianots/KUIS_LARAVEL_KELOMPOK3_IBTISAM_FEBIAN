<?php

namespace Database\Seeders;

use App\Models\User;
// TODO: Import models: Kamar, Penyewa, KontrakSewa, Pembayaran
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
        ]);


        // TODO: Buat data dummy untuk testing (OPSIONAL tapi direkomendasikan)
        // Contoh struktur:

        
        // 1. Buat 10-20 kamar dengan berbagai tipe
        \App\Models\Kamar::create([
            'nomor_kamar' => 'A101',
            'tipe_kamar' => 'Single',
            'harga_per_bulan' => 1500000,
            'status' => 'tersedia',
        ]);

        
        // 2. Buat 5-10 penyewa
        \App\Models\Penyewa::create([
            'nama' => 'Budi Santoso',
            'alamat' => 'Jl. Merdeka No. 10',
            'no_telepon' => '081234567890',
            'email' => 'budi@example.com',
        ]);
        
        // 3. Buat 5-8 kontrak sewa (hubungkan penyewa & kamar)
        \App\Models\KontrakSewa::create([
            'penyewa_id' => 1,
            'kamar_id' => 1,
            'tanggal_mulai' => '2024-01-01',
            'tanggal_selesai' => '2024-12-31',
            'harga_bulanan' => 1500000,
            'status' => 'terisi',
        ]); // Jangan lupa update status kamar jadi 'terisi'
        
        
        // 4. Buat 15-20 pembayaran (beberapa lunas, beberapa tertunggak)
        \App\Models\Pembayaran::create([
            'kontrak_sewa_id' => 1,
            'tanggal_pembayaran' => '2024-01-05',
            'jumlah_pembayaran' => 1500000,
            'status' => 'lunas',
        ]);
    }
}
