<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\LabelAset;
use App\Models\Lokasi;
use App\Models\Pemeliharaan;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Aset::count();
        $perKondisi = Aset::selectRaw('kondisi, count(*) as jumlah')->groupBy('kondisi')->pluck('jumlah', 'kondisi');
        $perKategori = Aset::selectRaw('kategori, count(*) as jumlah')->groupBy('kategori')->pluck('jumlah', 'kategori');

        return view('dashboard', [
            'totalAset' => $total,
            'totalLokasi' => Lokasi::count(),
            'labelTerpasang' => LabelAset::where('status', LabelAset::TERPASANG)->count(),
            'totalPemeliharaan' => Pemeliharaan::count(),
            'asetBermasalah' => $total - ($perKondisi['Baik'] ?? 0),
            'perKondisi' => $perKondisi,
            'perKategori' => $perKategori,
            'terbaru' => Pemeliharaan::with(['aset', 'user'])->latest('tanggal')->latest('id')->take(5)->get(),
        ]);
    }
}
