<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Pemeliharaan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password disimpan dalam bentuk hash (bcrypt), bukan teks biasa.
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@kampus.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
        $user = User::create([
            'name' => 'Staf Lab',
            'email' => 'user@kampus.test',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        $server = Lokasi::create(['nama_lokasi' => 'Ruang Server', 'gedung' => 'Gedung Rektorat', 'lantai' => '1', 'keterangan' => 'Pusat data kampus']);
        $lab1 = Lokasi::create(['nama_lokasi' => 'Lab Jaringan', 'gedung' => 'Gedung Teknik', 'lantai' => '2', 'keterangan' => 'Lab praktikum jaringan']);
        $lab2 = Lokasi::create(['nama_lokasi' => 'Lab Komputer 1', 'gedung' => 'Gedung Teknik', 'lantai' => '3']);

        foreach (Kategori::DEFAULTS as $kat) {
            Kategori::firstOrCreate(['nama' => $kat['nama']], ['kode_prefix' => $kat['kode_prefix']]);
        }

        $a1 = Aset::create(['kode_aset' => 'SRV-001', 'nama' => 'Server Rack Dell R740', 'kategori' => 'Server', 'merek' => 'Dell', 'kondisi' => 'Baik', 'tanggal_beli' => '2023-02-10', 'lokasi_id' => $server->id]);
        Aset::create(['kode_aset' => 'SW-001', 'nama' => 'Switch Core 48 Port', 'kategori' => 'Switch', 'merek' => 'Cisco', 'kondisi' => 'Baik', 'tanggal_beli' => '2022-08-01', 'lokasi_id' => $server->id]);
        $a3 = Aset::create(['kode_aset' => 'RT-001', 'nama' => 'Router Gateway', 'kategori' => 'Router', 'merek' => 'MikroTik', 'kondisi' => 'Rusak', 'tanggal_beli' => '2021-05-20', 'lokasi_id' => $lab1->id]);
        Aset::create(['kode_aset' => 'AP-001', 'nama' => 'Access Point Lantai 2', 'kategori' => 'Access Point', 'merek' => 'Ubiquiti', 'kondisi' => 'Baik', 'tanggal_beli' => '2023-01-15', 'lokasi_id' => $lab1->id]);
        $a5 = Aset::create(['kode_aset' => 'PC-001', 'nama' => 'PC Lab Komputer 01', 'kategori' => 'PC / Laptop', 'merek' => 'Lenovo', 'kondisi' => 'Dalam Perbaikan', 'tanggal_beli' => '2020-09-09', 'lokasi_id' => $lab2->id]);

        Pemeliharaan::create(['aset_id' => $a3->id, 'user_id' => $user->id, 'tanggal' => now()->subDays(3), 'keluhan' => 'Koneksi sering putus pada jam sibuk.', 'status' => 'Dilaporkan']);
        Pemeliharaan::create(['aset_id' => $a5->id, 'user_id' => $user->id, 'tanggal' => now()->subDays(7), 'keluhan' => 'PC tidak mau menyala.', 'tindakan' => 'Penggantian power supply.', 'status' => 'Diproses']);
        Pemeliharaan::create(['aset_id' => $a1->id, 'user_id' => $admin->id, 'tanggal' => now()->subDays(30), 'keluhan' => 'Pembersihan debu rutin.', 'tindakan' => 'Pembersihan dan pengecekan fan.', 'status' => 'Selesai']);
    }
}
