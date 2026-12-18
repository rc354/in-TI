<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\LabelAset;
use Illuminate\Http\Request;

class LabelController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $items = Aset::with(['lokasi', 'label'])
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode_aset', 'like', "%{$q}%")
                    ->orWhere('merek', 'like', "%{$q}%");
            }))
            ->orderBy('kode_aset')
            ->paginate(10)
            ->withQueryString();

        return view('label.index', compact('items', 'q'));
    }

    /** Buat label baru, atau buat ulang bila data aset berubah setelah label dibuat. */
    public function store(Aset $aset)
    {
        $aset->load(['lokasi', 'label']);
        $state = $aset->labelState();

        if (! in_array($state, ['belum', 'ulang'], true)) {
            return redirect()->route('label.index')->with('error', 'Label untuk aset ini sudah dibuat.');
        }

        LabelAset::updateOrCreate(
            ['aset_id' => $aset->id],
            [
                'status' => LabelAset::DIBUAT,
                'data' => $aset->labelData(),
                'dibuat_oleh' => auth()->id(),
                'dibuat_at' => now(),
                'dipasang_oleh' => null,
                'dipasang_at' => null,
            ]
        );

        $pesan = $state === 'ulang'
            ? 'Label berhasil dibuat ulang. Cetak, tempel, lalu tekan "Pasang".'
            : 'Label berhasil dibuat. Cetak, tempel, lalu tekan "Pasang".';

        return redirect()->route('label.show', $aset)->with('success', $pesan);
    }

    public function show(Aset $aset)
    {
        $aset->load(['lokasi', 'label']);
        $label = $aset->label;

        if (! $label || $aset->labelState() === 'ulang') {
            return redirect()->route('label.index')->with('error', 'Label belum ada atau perlu dibuat ulang karena data aset berubah.');
        }

        return view('label.show', ['aset' => $aset, 'label' => $label]);
    }

    public function pasang(Aset $aset)
    {
        $aset->load(['lokasi', 'label']);

        if ($aset->labelState() !== 'dibuat') {
            return redirect()->route('label.index')->with('error', 'Label belum siap dipasang (belum dibuat, sudah terpasang, atau perlu dibuat ulang).');
        }

        $aset->label->update([
            'status' => LabelAset::TERPASANG,
            'dipasang_oleh' => auth()->id(),
            'dipasang_at' => now(),
        ]);

        return redirect()->route('label.index')->with('success', 'Label ' . $aset->kode_aset . ' selesai dipasang.');
    }
}
