@extends('layouts.app')
@section('title', 'Label ' . $aset->kode_aset)
@section('content')
@php
    $d = $label->data;
    $tanggal = !empty($d['tanggal_beli']) ? \Illuminate\Support\Carbon::parse($d['tanggal_beli'])->locale('id')->translatedFormat('d F Y') : '-';
@endphp
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap">
<style>
    .label-wrap { overflow-x: auto; }
    .label-box {
        width: 700px; min-height: 214px; background: #fff; color: #000; border: 2px solid #000;
        padding: 16px 22px; display: flex; flex-direction: column;
        font-family: 'Poppins', Arial, sans-serif; box-sizing: border-box;
    }
    .label-title { text-align: center; font-weight: 700; text-decoration: underline; font-size: 19px; letter-spacing: .3px; margin-bottom: 14px; }
    .label-body { display: flex; align-items: stretch; gap: 20px; flex: 1; }
    .label-fields { flex: 1; font-size: 17px; line-height: 1.55; }
    .label-fields b { font-weight: 600; }
    .label-kode {
        width: 190px; flex-shrink: 0; border-left: 2px solid #000; padding-left: 18px;
        display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;
    }
    .label-kode small { font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase; color: #333; }
    .label-kode strong { font-size: 26px; font-weight: 700; word-break: break-all; line-height: 1.2; }
    @media print {
        body * { visibility: hidden; }
        #labelArea, #labelArea * { visibility: visible; }
        #labelArea { position: absolute; left: 0; top: 0; }
        @page { margin: 10mm; }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Label Aset</h4>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('label.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        <button type="button" class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
        <button type="button" class="btn btn-outline-primary" id="btnUnduh"><i class="bi bi-download"></i> Unduh gambar</button>
        @if ($label->status === \App\Models\LabelAset::DIBUAT)
            <form action="{{ route('label.pasang', $aset) }}" method="POST" class="d-inline" onsubmit="return confirm('Pastikan label sudah dicetak dan ditempel pada aset. Tandai sebagai terpasang?')">
                @csrf
                <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Pasang</button>
            </form>
        @endif
    </div>
</div>

<div class="mb-3">
    @if ($label->status === \App\Models\LabelAset::TERPASANG)
        <span class="badge bg-success fs-6"><i class="bi bi-check-circle"></i> Label selesai dipasang</span>
        @if ($label->dipasang_at)<span class="text-muted small ms-2">{{ $label->dipasang_at->format('d M Y H:i') }}</span>@endif
    @else
        <span class="badge bg-warning text-dark fs-6">Label sudah dibuat, belum dipasang</span>
    @endif
</div>

<div class="label-wrap">
    <div id="labelArea">
        <div class="label-box" id="labelBox">
            <div class="label-title">LABEL INVENTARIS BARANG</div>
            <div class="label-body">
                <div class="label-fields">
                    <div><b>Nama Barang:</b> {{ $d['nama'] ?? '-' }}</div>
                    <div><b>Kategori:</b> {{ $d['kategori'] ?? '-' }}</div>
                    <div><b>Merek:</b> {{ $d['merek'] ?? '-' }}</div>
                    <div><b>Tanggal Pembelian:</b> {{ $tanggal }}</div>
                    <div><b>Lokasi:</b> {{ $d['lokasi'] ?? '-' }}</div>
                </div>
                <div class="label-kode">
                    <small>Kode</small>
                    <strong>{{ $d['kode'] ?? $aset->kode_aset }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
document.getElementById('btnUnduh')?.addEventListener('click', async () => {
    const btn = document.getElementById('btnUnduh');
    const box = document.getElementById('labelBox');
    btn.disabled = true;
    try {
        if (document.fonts?.ready) { await document.fonts.ready; }
        const canvas = await html2canvas(box, { scale: 2, backgroundColor: '#ffffff' });
        const link = document.createElement('a');
        link.download = @json('label-' . ($d['kode'] ?? $aset->kode_aset) . '.png');
        link.href = canvas.toDataURL('image/png');
        link.click();
    } catch (e) {
        alert('Gagal membuat gambar. Gunakan tombol Cetak lalu simpan sebagai PDF.');
    } finally {
        btn.disabled = false;
    }
});
</script>
@endpush
