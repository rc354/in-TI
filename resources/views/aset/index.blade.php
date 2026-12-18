@extends('layouts.app')
@section('title', 'Aset TI')
@section('content')
@php
    $kondisiColor = ['Baik' => 'success', 'Dalam Perbaikan' => 'info text-dark', 'Rusak' => 'danger'];
@endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Aset Infrastruktur TI</h4>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('aset.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Aset</a>
    @endif
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari kode, nama, atau merek..."></div>
    <div class="col-md-3">
        <select name="kondisi" class="form-select">
            <option value="">Semua kondisi</option>
            @foreach (\App\Models\Aset::KONDISI as $k)
                <option value="{{ $k }}" @selected(request('kondisi') === $k)>{{ $k }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="{{ route('aset.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Merek</th><th>Lokasi</th><th>Tgl Beli</th><th>Kondisi</th>@if (auth()->user()->isAdmin())<th>Label</th><th class="text-end">Aksi</th>@endif</tr></thead>
    <tbody>
    @forelse ($items as $row)
        <tr>
            <td class="fw-semibold">{{ $row->kode_aset }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->kategori }}</td>
            <td>{{ $row->merek ?? '-' }}</td>
            <td>{{ $row->lokasi->nama_lokasi }} <div class="small text-muted">{{ $row->lokasi->gedung }}</div></td>
            <td>{{ $row->tanggal_beli?->format('d M Y') ?? '-' }}</td>
            <td><span class="badge bg-{{ $kondisiColor[$row->kondisi] ?? 'secondary' }}">{{ $row->kondisi }}</span></td>
            @if (auth()->user()->isAdmin())
            <td>@include('label._badge', ['aset' => $row])</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('aset.edit', $row) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('aset.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus aset ini beserta riwayat pemeliharaannya?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
            @endif
        </tr>
    @empty
        <tr><td colspan="{{ auth()->user()->isAdmin() ? 9 : 7 }}" class="text-center text-muted py-4">Belum ada data aset.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
