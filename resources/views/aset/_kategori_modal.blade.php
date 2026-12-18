<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-labelledby="modalTambahKategoriLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formTambahKategori">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahKategoriLabel">Tambah Kategori Aset</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none py-2 small" id="modalKategoriError"></div>
                    <div class="mb-3">
                        <label class="form-label" for="modalKategoriNama">Aset / Nama Kategori</label>
                        <input type="text" name="nama" id="modalKategoriNama" class="form-control" placeholder="Misal: Keyboard" maxlength="30" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="modalKategoriKode">Kode Aset</label>
                        <input type="text" name="kode_prefix" id="modalKategoriKode" class="form-control text-uppercase" placeholder="Misal: KBD" maxlength="10" required>
                        <div class="form-text">
                            Kode aset otomatis akan dibuat dengan format: <strong id="previewKodeAset">KBD-001</strong>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanKategori">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const kategoriSelect = document.getElementById('kategoriSelect');
    const kodeAsetInput = document.getElementById('kodeAsetInput');
    const modalEl = document.getElementById('modalTambahKategori');
    const formKategori = document.getElementById('formTambahKategori');
    const namaInput = document.getElementById('modalKategoriNama');
    const kodeInput = document.getElementById('modalKategoriKode');
    const previewKode = document.getElementById('previewKodeAset');
    const errorBox = document.getElementById('modalKategoriError');
    const submitBtn = document.getElementById('btnSimpanKategori');

    const applyAutoKode = () => {
        if (!kodeAsetInput || kodeAsetInput.dataset.autoKode !== '1') return;
        const selected = kategoriSelect.options[kategoriSelect.selectedIndex];
        const nextKode = selected?.dataset?.nextKode || '';
        kodeAsetInput.value = nextKode;
    };

    kategoriSelect?.addEventListener('change', applyAutoKode);

    if (kodeAsetInput?.dataset.autoKode === '1' && kategoriSelect?.value && !kodeAsetInput.value) {
        applyAutoKode();
    }

    const updatePreview = () => {
        const clean = kodeInput.value.toUpperCase().replace(/[^A-Z0-9-]/g, '').replace(/^-+|-+$/g, '');
        previewKode.textContent = `${clean || 'KBD'}-001`;
    };

    kodeInput?.addEventListener('input', updatePreview);

    modalEl?.addEventListener('shown.bs.modal', () => {
        errorBox.classList.add('d-none');
        errorBox.textContent = '';
        formKategori.reset();
        updatePreview();
        namaInput.focus();
    });

    formKategori?.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.classList.add('d-none');
        errorBox.textContent = '';
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';

        try {
            const response = await fetch(@json(route('kategori.store')), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(formKategori),
            });

            const isJson = response.headers.get('content-type')?.includes('application/json');
            const data = isJson ? await response.json() : null;

            if (!response.ok) {
                if (response.status === 419) {
                    throw new Error('Sesi telah berakhir. Silakan muat ulang halaman.');
                }
                const firstError = data?.errors ? Object.values(data.errors).flat()[0] : null;
                throw new Error(firstError || data?.message || 'Gagal menambahkan kategori.');
            }

            const option = document.createElement('option');
            option.value = data.nama;
            option.textContent = data.nama;
            option.dataset.nextKode = data.next_kode;
            kategoriSelect.appendChild(option);
            kategoriSelect.value = data.nama;
            kategoriSelect.dispatchEvent(new Event('change'));

            bootstrap.Modal.getInstance(modalEl)?.hide();
        } catch (err) {
            errorBox.textContent = err.message || 'Terjadi kesalahan saat menyimpan kategori.';
            errorBox.classList.remove('d-none');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Simpan';
        }
    });
});
</script>
@endpush
