@php
    $v = fn ($f) => old($f, isset($item) ? $item->$f : '');
    $tgl = old('tanggal_beli', isset($item) ? $item->tanggal_beli?->format('Y-m-d') : '');
@endphp
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label" for="kodeAsetInput">Kode Aset</label>
        <input type="text" name="kode_aset" id="kodeAsetInput" value="{{ $v('kode_aset') }}" data-auto-kode="1" class="form-control bg-light @error('kode_aset') is-invalid @enderror" placeholder="Otomatis dari kategori" readonly>
        @error('kode_aset') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Otomatis dibuat saat kategori dipilih.</div>
    </div>
    <div class="col-md-8 mb-3">
        <label class="form-label" for="namaAsetInput">Nama Aset</label>
        <input type="text" name="nama" id="namaAsetInput" value="{{ $v('nama') }}" class="form-control @error('nama') is-invalid @enderror" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="kategoriSelect">Kategori</label>
        <div class="input-group">
            <select name="kategori" id="kategoriSelect" class="form-select @error('kategori') is-invalid @enderror" required>
                <option value="">-- Pilih --</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat->nama }}" data-next-kode="{{ $kat->next_kode }}" @selected($v('kategori') === $kat->nama)>{{ $kat->nama }}</option>
                @endforeach
            </select>
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKategori" title="Tambah Kategori Baru">
                <i class="bi bi-plus-lg"></i>
            </button>
        </div>
        @error('kategori') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="merekInput">Merek</label>
        <input type="text" name="merek" id="merekInput" value="{{ $v('merek') }}" class="form-control">
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="lokasiSelect">Lokasi</label>
        <select name="lokasi_id" id="lokasiSelect" class="form-select @error('lokasi_id') is-invalid @enderror" required>
            <option value="">-- Pilih lokasi --</option>
            @foreach ($lokasiList as $l)
                <option value="{{ $l->id }}" @selected((string) $v('lokasi_id') === (string) $l->id)>{{ $l->nama_lokasi }} ({{ $l->gedung }})</option>
            @endforeach
        </select>
        @error('lokasi_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="tanggalBeliInput">Tanggal Pembelian</label>
        <input type="date" name="tanggal_beli" id="tanggalBeliInput" value="{{ $tgl }}" class="form-control @error('tanggal_beli') is-invalid @enderror">
        @error('tanggal_beli') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<button class="btn btn-primary" type="submit">Simpan</button>
<a href="{{ route('aset.index') }}" class="btn btn-secondary">Batal</a>
