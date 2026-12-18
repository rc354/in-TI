@php
    $v = fn ($f) => old($f, isset($item) ? $item->$f : '');
    $tgl = old('tanggal', isset($item) ? $item->tanggal->format('Y-m-d') : now()->format('Y-m-d'));
    $isAdmin = auth()->user()->isAdmin();
@endphp

@if ($isAdmin)
<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Aset</label>
        <input type="text" class="form-control bg-light" value="{{ $item->aset->kode_aset }} - {{ $item->aset->nama }}" readonly>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Tanggal</label>
        <input type="text" class="form-control bg-light" value="{{ $item->tanggal->format('d M Y') }}" readonly>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Keluhan / Masalah</label>
    <textarea rows="3" class="form-control bg-light" readonly>{{ $item->keluhan }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label" for="tindakanInput">Tindakan Perbaikan</label>
    <textarea name="tindakan" id="tindakanInput" rows="3" class="form-control @error('tindakan') is-invalid @enderror">{{ $v('tindakan') }}</textarea>
    @error('tindakan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label" for="statusSelect">Status</label>
    <select name="status" id="statusSelect" class="form-select @error('status') is-invalid @enderror" required>
        @foreach (\App\Models\Pemeliharaan::STATUS as $s)
            <option value="{{ $s }}" @selected(($v('status') ?: 'Dilaporkan') === $s)>{{ $s }}</option>
        @endforeach
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
@else
<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label" for="asetSelect">Aset</label>
        <select name="aset_id" id="asetSelect" class="form-select @error('aset_id') is-invalid @enderror" required>
            <option value="">-- Pilih aset --</option>
            @foreach ($asetList as $a)
                <option value="{{ $a->id }}" @selected((string) $v('aset_id') === (string) $a->id)>{{ $a->kode_aset }} - {{ $a->nama }}</option>
            @endforeach
        </select>
        @error('aset_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($asetList->isEmpty())
            <div class="form-text text-danger">Semua aset sudah memiliki laporan aktif. Aset dapat dilaporkan lagi setelah laporan sebelumnya dihapus oleh Admin atau dibatalkan.</div>
        @else
            <div class="form-text">Hanya aset yang belum memiliki laporan aktif yang ditampilkan.</div>
        @endif
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="tanggalInput">Tanggal</label>
        <input type="date" name="tanggal" id="tanggalInput" value="{{ $tgl }}" class="form-control @error('tanggal') is-invalid @enderror" required>
        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="keluhanInput">Keluhan / Masalah</label>
    <textarea name="keluhan" id="keluhanInput" rows="3" class="form-control @error('keluhan') is-invalid @enderror" required>{{ $v('keluhan') }}</textarea>
    @error('keluhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
@endif

<button class="btn btn-primary" type="submit">Simpan</button>
<a href="{{ route('pemeliharaan.index') }}" class="btn btn-secondary">Batal</a>
