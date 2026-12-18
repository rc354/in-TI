<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AsetController extends Controller
{
    private function createRules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:30', Rule::exists('kategori', 'nama')],
            'merek' => ['nullable', 'string', 'max:255'],
            'tanggal_beli' => ['nullable', 'date'],
            'lokasi_id' => ['required', 'exists:lokasi,id'],
        ];
    }

    private function updateRules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'lokasi_id' => ['required', 'exists:lokasi,id'],
        ];
    }

    private function lokasiList()
    {
        return Lokasi::orderBy('gedung')->orderBy('nama_lokasi')->get();
    }

    private function createFormData(): array
    {
        $existingCodes = Aset::pluck('kode_aset');
        $kategoriList = Kategori::orderBy('id')->get()->each(function (Kategori $kat) use ($existingCodes) {
            $kat->next_kode = Aset::generateNextKode($kat->kode_prefix, $existingCodes);
        });

        return [
            'lokasiList' => $this->lokasiList(),
            'kategoriList' => $kategoriList,
        ];
    }

    public function index(Request $request)
    {
        $q = $request->query('q');
        $items = Aset::with(['lokasi', 'label'])
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode_aset', 'like', "%{$q}%")
                    ->orWhere('merek', 'like', "%{$q}%");
            }))
            ->when($request->query('kondisi'), fn ($query, $k) => $query->where('kondisi', $k))
            ->orderBy('kode_aset')
            ->paginate(10)
            ->withQueryString();

        return view('aset.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('aset.create', $this->createFormData());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->createRules());
        $kategori = Kategori::where('nama', $data['kategori'])->firstOrFail();
        $data['kode_aset'] = Aset::generateNextKode($kategori->kode_prefix);
        $data['kondisi'] = 'Baik';

        Aset::create($data);
        return redirect()->route('aset.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Aset $aset)
    {
        return view('aset.edit', [
            'item' => $aset,
            'lokasiList' => $this->lokasiList(),
        ]);
    }

    public function update(Request $request, Aset $aset)
    {
        $aset->update($request->validate($this->updateRules()));
        return redirect()->route('aset.index')->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        $aset->delete();
        return redirect()->route('aset.index')->with('success', 'Aset berhasil dihapus.');
    }
}
