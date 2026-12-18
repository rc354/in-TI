@php $v = fn ($f) => old($f, isset($item) ? $item->$f : ''); @endphp
<div class="mb-3">
    <label class="form-label">Nama Lokasi</label>
    <input type="text" name="nama_lokasi" value="{{ $v('nama_lokasi') }}" class="form-control @error('nama_lokasi') is-invalid @enderror" required>
    @error('nama_lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Gedung</label>
        <input type="text" name="gedung" value="{{ $v('gedung') }}" class="form-control @error('gedung') is-invalid @enderror" required>
        @error('gedung') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Lantai</label>
        <input type="text" name="lantai" value="{{ $v('lantai') }}" class="form-control @error('lantai') is-invalid @enderror">
        @error('lantai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea name="keterangan" rows="3" class="form-control">{{ $v('keterangan') }}</textarea>
</div>
<button class="btn btn-primary" type="submit">Simpan</button>
<a href="{{ route('lokasi.index') }}" class="btn btn-secondary">Batal</a>
