@extends('layouts.app')
@section('title', 'Label')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Label Aset TI</h4>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6"><input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari kode, nama, atau merek..."></div>
    <div class="col-md-6"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="{{ route('label.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0 align-middle">
    <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Merek</th><th>Lokasi</th><th>Label</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $row)
        @php $state = $row->labelState(); @endphp
        <tr>
            <td class="fw-semibold">{{ $row->kode_aset }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->kategori }}</td>
            <td>{{ $row->merek ?? '-' }}</td>
            <td>{{ $row->lokasi->nama_lokasi }} <div class="small text-muted">{{ $row->lokasi->gedung }}</div></td>
            <td>
                @include('label._badge', ['aset' => $row])
                @if ($state === 'terpasang' && $row->label->dipasang_at)
                    <div class="small text-muted">{{ $row->label->dipasang_at->format('d M Y') }}</div>
                @endif
                @if ($state === 'ulang')
                    <div class="small text-danger">Data aset berubah, label perlu dicetak ulang.</div>
                @endif
            </td>
            <td class="text-end text-nowrap">
                @if ($state === 'belum')
                    <form action="{{ route('label.store', $row) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-primary"><i class="bi bi-tag"></i> Buat label</button>
                    </form>
                @elseif ($state === 'ulang')
                    <form action="{{ route('label.store', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Buat ulang label? Label baru harus dicetak dan dipasang kembali.')">
                        @csrf
                        <button class="btn btn-sm btn-danger"><i class="bi bi-arrow-repeat"></i> Buat ulang</button>
                    </form>
                @elseif ($state === 'dibuat')
                    <a href="{{ route('label.show', $row) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> Lihat label</a>
                    <form action="{{ route('label.pasang', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Pastikan label sudah dicetak dan ditempel pada aset. Tandai sebagai terpasang?')">
                        @csrf
                        <button class="btn btn-sm btn-success"><i class="bi bi-check2-circle"></i> Pasang</button>
                    </form>
                @else
                    <a href="{{ route('label.show', $row) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Lihat label</a>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data aset.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
