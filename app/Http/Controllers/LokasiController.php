<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_lokasi' => ['required', 'string', 'max:255'],
            'gedung' => ['required', 'string', 'max:255'],
            'lantai' => ['nullable', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    public function index()
    {
        return view('lokasi.index', ['items' => Lokasi::withCount('aset')->orderBy('gedung')->orderBy('nama_lokasi')->paginate(10)]);
    }

    public function create()
    {
        return view('lokasi.create');
    }

    public function store(Request $request)
    {
        Lokasi::create($request->validate($this->rules()));
        return redirect()->route('lokasi.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Lokasi $lokasi)
    {
        return view('lokasi.edit', ['item' => $lokasi]);
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $lokasi->update($request->validate($this->rules()));
        return redirect()->route('lokasi.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->aset()->exists()) {
            return back()->with('error', 'Lokasi tidak dapat dihapus karena masih memiliki aset.');
        }
        $lokasi->delete();
        return redirect()->route('lokasi.index')->with('success', 'Lokasi berhasil dihapus.');
    }
}
