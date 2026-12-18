@extends('layouts.app')
@section('title', auth()->user()->isAdmin() ? 'Pemeliharaan' : 'Laporan')
@section('content')
@php $isAdmin = auth()->user()->isAdmin(); @endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ $isAdmin ? 'Pemeliharaan Aset' : 'Laporan Kerusakan' }}</h4>
    @if ($isAdmin)
        <a href="{{ route('riwayat.index') }}" class="btn btn-outline-primary"><i class="bi bi-clock-history"></i> Riwayat Laporan</a>
    @else
        <a href="{{ route('pemeliharaan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Laporan</a>
    @endif
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>Tanggal</th><th>Aset</th><th>Keluhan</th><th>Tindakan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $row)
        @php
            $isOwnPending = !$isAdmin && $row->user_id === auth()->id() && $row->status === 'Dilaporkan';
            $bolehEdit = $isAdmin || $isOwnPending;
            $bolehHapus = ($isAdmin && $row->status === 'Selesai') || $isOwnPending;
        @endphp
        <tr>
            <td class="text-nowrap">{{ $row->tanggal->format('d M Y') }}</td>
            <td><span class="fw-semibold">{{ $row->aset->kode_aset }}</span><div class="small text-muted">{{ $row->aset->nama }}</div></td>
            <td>{{ $row->keluhan }}</td>
            <td>{{ $row->tindakan ?? '-' }}</td>
            <td>@include('pemeliharaan._badge', ['status' => $row->status])</td>
            <td class="text-end text-nowrap">
                @if ($bolehEdit)
                    <a href="{{ route('pemeliharaan.edit', $row) }}" class="btn btn-sm btn-warning" title="Ubah"><i class="bi bi-pencil"></i></a>
                @endif
                @if ($bolehHapus && $isAdmin)
                    <form action="{{ route('pemeliharaan.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Laporan akan dipindahkan ke Riwayat Laporan dan aset ini dapat dilaporkan kembali. Lanjutkan?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                    </form>
                @elseif ($bolehHapus)
                    <button type="button" class="btn btn-sm btn-danger" title="Hapus laporan"
                        data-bs-toggle="modal" data-bs-target="#modalHapusLaporan"
                        data-action="{{ route('pemeliharaan.destroy', $row) }}"
                        data-aset="{{ $row->aset->kode_aset }} - {{ $row->aset->nama }}">
                        <i class="bi bi-trash"></i>
                    </button>
                @endif
                @if (!$bolehEdit && !$bolehHapus)
                    <span class="text-muted small">-</span>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">{{ $isAdmin ? 'Belum ada data pemeliharaan.' : 'Belum ada laporan.' }}</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>

@unless ($isAdmin)
<div class="modal fade" id="modalHapusLaporan" tabindex="-1" aria-labelledby="modalHapusLaporanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="#" id="formHapusLaporan">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHapusLaporanLabel">Hapus Laporan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Aset: <strong id="hapusAsetNama">-</strong></p>
                    <label class="form-label" for="alasanHapus">Alasan menghapus laporan</label>
                    <textarea name="alasan" id="alasanHapus" rows="3" class="form-control" minlength="5" maxlength="500" placeholder="Misal: ternyata aset tidak rusak" required></textarea>
                    <div class="form-text">Laporan akan dicatat di riwayat laporan beserta alasan ini.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endunless
@endsection

@push('scripts')
@unless ($isAdmin)
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('modalHapusLaporan');
    modalEl?.addEventListener('show.bs.modal', (event) => {
        const btn = event.relatedTarget;
        document.getElementById('formHapusLaporan').action = btn.dataset.action;
        document.getElementById('hapusAsetNama').textContent = btn.dataset.aset;
        document.getElementById('alasanHapus').value = '';
    });
    modalEl?.addEventListener('shown.bs.modal', () => document.getElementById('alasanHapus').focus());
});
</script>
@endunless
@endpush
