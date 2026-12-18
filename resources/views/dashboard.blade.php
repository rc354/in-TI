@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h4 class="mb-3">Dashboard</h4>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card stat-card border-primary shadow-sm"><div class="card-body">
        <div class="text-muted small">Total Aset TI</div><div class="fs-2 fw-bold">{{ $totalAset }}</div></div></div></div>
    @if (auth()->user()->isAdmin())
    <div class="col-6 col-lg-3"><div class="card stat-card border-success shadow-sm"><div class="card-body">
        <div class="text-muted small">Jumlah Lokasi</div><div class="fs-2 fw-bold">{{ $totalLokasi }}</div></div></div></div>
    @else
    <div class="col-6 col-lg-3"><div class="card stat-card border-success shadow-sm"><div class="card-body">
        <div class="text-muted small">Label Terpasang</div><div class="fs-2 fw-bold">{{ $labelTerpasang }} <span class="fs-6 text-muted">/ {{ $totalAset }}</span></div></div></div></div>
    @endif
    <div class="col-6 col-lg-3"><div class="card stat-card border-danger shadow-sm"><div class="card-body">
        <div class="text-muted small">Aset Perlu Perhatian</div><div class="fs-2 fw-bold">{{ $asetBermasalah }}</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat-card border-warning shadow-sm"><div class="card-body">
        <div class="text-muted small">{{ auth()->user()->isAdmin() ? 'Catatan Pemeliharaan' : 'Laporan Aktif' }}</div><div class="fs-2 fw-bold">{{ $totalPemeliharaan }}</div></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Aset per Kondisi</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                @if ($perKondisi->isNotEmpty())
                    <div class="w-100" style="max-width: 280px; height: 260px;">
                        <canvas id="chartKondisi"></canvas>
                    </div>
                @else
                    <div class="text-muted">Belum ada data.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Aset per Kategori</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                @if ($perKategori->isNotEmpty())
                    <div class="w-100" style="max-width: 280px; height: 260px;">
                        <canvas id="chartKategori"></canvas>
                    </div>
                @else
                    <div class="text-muted">Belum ada data.</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100"><div class="card-header bg-white fw-semibold">{{ auth()->user()->isAdmin() ? 'Pemeliharaan Terbaru' : 'Laporan Terbaru' }}</div>
            <ul class="list-group list-group-flush">
                @forelse ($terbaru as $p)
                    <li class="list-group-item">
                        <div class="fw-semibold">{{ $p->aset->nama }}</div>
                        <div class="small text-muted">{{ $p->tanggal->format('d M Y') }} - {{ \Illuminate\Support\Str::limit($p->keluhan, 50) }}</div>
                        @include('pemeliharaan._badge', ['status' => $p->status])
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada data.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if ($perKondisi->isNotEmpty() || $perKategori->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const pieOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 12, padding: 12 }
            }
        }
    };

    const kondisiData = @json($perKondisi);
    const kondisiCanvas = document.getElementById('chartKondisi');
    if (kondisiCanvas && Object.keys(kondisiData).length) {
        const kondisiColors = {
            'Baik': '#198754',
            'Dalam Perbaikan': '#0dcaf0',
            'Rusak': '#dc3545'
        };
        const labels = Object.keys(kondisiData);
        new Chart(kondisiCanvas, {
            type: 'pie',
            data: {
                labels,
                datasets: [{
                    data: Object.values(kondisiData),
                    backgroundColor: labels.map(l => kondisiColors[l] || '#6c757d'),
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: pieOptions
        });
    }

    const kategoriData = @json($perKategori);
    const kategoriCanvas = document.getElementById('chartKategori');
    if (kategoriCanvas && Object.keys(kategoriData).length) {
        const palette = ['#0d6efd', '#6610f2', '#20c997', '#fd7e14', '#d63384', '#0dcaf0', '#198754', '#ffc107', '#6c757d'];
        const labels = Object.keys(kategoriData);
        new Chart(kategoriCanvas, {
            type: 'pie',
            data: {
                labels,
                datasets: [{
                    data: Object.values(kategoriData),
                    backgroundColor: labels.map((_, idx) => palette[idx % palette.length]),
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: pieOptions
        });
    }
});
</script>
@endif
@endpush
