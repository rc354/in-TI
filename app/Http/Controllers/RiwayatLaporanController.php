<?php

namespace App\Http\Controllers;

use App\Models\RiwayatLaporan;
use Illuminate\Http\Request;

class RiwayatLaporanController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $jenis = $request->query('jenis');

        $items = RiwayatLaporan::query()
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('aset_kode', 'like', "%{$q}%")
                    ->orWhere('aset_nama', 'like', "%{$q}%")
                    ->orWhere('pelapor_nama', 'like', "%{$q}%")
                    ->orWhere('alasan', 'like', "%{$q}%");
            }))
            ->when(in_array($jenis, [RiwayatLaporan::SELESAI, RiwayatLaporan::DIBATALKAN], true), fn ($query) => $query->where('jenis', $jenis))
            ->latest('diarsipkan_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('riwayat.index', compact('items', 'q', 'jenis'));
    }
}
