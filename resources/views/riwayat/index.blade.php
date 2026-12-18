@extends('layouts.app')
@section('title', 'Riwayat Laporan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Riwayat Laporan</h4>
    <a href="{{ route('pemeliharaan.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Pemeliharaan</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari kode/nama aset, pelapor, atau alasan..."></div>
    <div class="col-md-3">
        <select name="jenis" class="form-select">
            <option value="">Semua jenis</option>
            <option value="Selesai" @selected($jenis === 'Selesai')>Selesai</option>
            <option value="Dibatalkan" @selected($jenis === 'Dibatalkan')>Dibatalkan</option>
        </select>
    </div>
    <div class="col-md-4"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>Diarsipkan</th><th>Aset</th><th>Pelapor</th><th>Tgl Laporan</th><th>Keluhan</th><th>Tindakan</th><th>Jenis</th><th>Alasan</th></tr></thead>
    <tbody>
    @forelse ($items as $row)
        <tr>
            <td class="text-nowrap">{{ $row->diarsipkan_at->format('d M Y H:i') }}<div class="small text-muted">oleh {{ $row->diarsipkan_nama }}</div></td>
            <td><span class="fw-semibold">{{ $row->aset_kode }}</span><div class="small text-muted">{{ $row->aset_nama }}</div></td>
            <td>{{ $row->pelapor_nama }}</td>
            <td class="text-nowrap">{{ $row->tanggal_laporan->format('d M Y') }}</td>
            <td>{{ $row->keluhan }}</td>
            <td>{{ $row->tindakan ?? '-' }}</td>
            <td><span class="badge bg-{{ $row->jenis === 'Selesai' ? 'success' : 'secondary' }}">{{ $row->jenis }}</span>
                <div class="small text-muted">status akhir: {{ $row->status_akhir }}</div></td>
            <td>{{ $row->alasan ?? '-' }}</td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada riwayat laporan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
