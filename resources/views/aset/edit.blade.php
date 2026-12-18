@extends('layouts.app')
@section('title', 'Ubah Aset')
@section('content')
<h4 class="mb-3">Ubah Aset</h4>
<div class="card shadow-sm"><div class="card-body">
    <form method="POST" action="{{ route('aset.update', $item) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Kode Aset</label>
                <input type="text" class="form-control bg-light" value="{{ $item->kode_aset }}" readonly>
            </div>
            <div class="col-md-8 mb-3">
                <label class="form-label" for="namaAsetInput">Nama Aset</label>
                <input type="text" name="nama" id="namaAsetInput" value="{{ old('nama', $item->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" class="form-control bg-light" value="{{ $item->kategori }}" readonly>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Merek</label>
                <input type="text" class="form-control bg-light" value="{{ $item->merek ?: '-' }}" readonly>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal Pembelian</label>
                <input type="text" class="form-control bg-light" value="{{ $item->tanggal_beli?->format('d M Y') ?? '-' }}" readonly>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="lokasiSelect">Lokasi</label>
            <select name="lokasi_id" id="lokasiSelect" class="form-select @error('lokasi_id') is-invalid @enderror" required>
                <option value="">-- Pilih lokasi --</option>
                @foreach ($lokasiList as $l)
                    <option value="{{ $l->id }}" @selected((string) old('lokasi_id', $item->lokasi_id) === (string) $l->id)>{{ $l->nama_lokasi }} ({{ $l->gedung }})</option>
                @endforeach
            </select>
            @error('lokasi_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a href="{{ route('aset.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
