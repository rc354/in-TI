@extends('layouts.app')
@section('title', 'Lokasi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Lokasi</h4>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('lokasi.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Lokasi</a>
    @endif
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>#</th><th>Nama Lokasi</th><th>Gedung</th><th>Lantai</th><th>Jumlah Aset</th><th>Keterangan</th>@if (auth()->user()->isAdmin())<th class="text-end">Aksi</th>@endif</tr></thead>
    <tbody>
    @forelse ($items as $i => $row)
        <tr>
            <td>{{ $items->firstItem() + $i }}</td>
            <td>{{ $row->nama_lokasi }}</td>
            <td>{{ $row->gedung }}</td>
            <td>{{ $row->lantai ?? '-' }}</td>
            <td><span class="badge bg-secondary">{{ $row->aset_count }}</span></td>
            <td>{{ $row->keterangan ?? '-' }}</td>
            @if (auth()->user()->isAdmin())
            <td class="text-end text-nowrap">
                <a href="{{ route('lokasi.edit', $row) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('lokasi.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lokasi ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
            @endif
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data lokasi.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
