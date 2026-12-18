<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function store(Request $request)
    {
        $request->merge([
            'nama' => trim((string) $request->input('nama')),
            'kode_prefix' => Kategori::normalizePrefix((string) $request->input('kode_prefix')),
        ]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:30', 'unique:kategori,nama'],
            'kode_prefix' => ['required', 'string', 'max:10', 'regex:/^[A-Z0-9]+(?:-[A-Z0-9]+)*$/', 'unique:kategori,kode_prefix'],
        ], [
            'nama.required' => 'Nama kategori aset wajib diisi.',
            'nama.max' => 'Nama kategori aset maksimal 30 karakter.',
            'nama.unique' => 'Kategori ini sudah ada.',
            'kode_prefix.required' => 'Kode aset wajib diisi.',
            'kode_prefix.max' => 'Kode aset maksimal 10 karakter.',
            'kode_prefix.regex' => 'Kode aset hanya boleh berisi huruf dan angka (misal: KBD).',
            'kode_prefix.unique' => 'Kode aset ini sudah digunakan kategori lain.',
        ]);

        $kategori = Kategori::create($data);

        return response()->json([
            'id' => $kategori->id,
            'nama' => $kategori->nama,
            'kode_prefix' => $kategori->kode_prefix,
            'next_kode' => Aset::generateNextKode($kategori->kode_prefix),
        ], 201);
    }
}
