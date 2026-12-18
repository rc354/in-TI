<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Pemeliharaan;
use App\Models\RiwayatLaporan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PemeliharaanController extends Controller
{
    private const PESAN_GANDA = 'Aset ini sudah memiliki laporan (Dilaporkan/Diproses/Selesai). Laporan baru bisa dibuat setelah laporan sebelumnya dihapus oleh Admin atau dibatalkan.';

    /** Admin boleh ubah semua; User hanya laporan miliknya yang masih berstatus Dilaporkan. */
    private function authorizeEdit(Pemeliharaan $item): void
    {
        $user = auth()->user();
        $own = $item->user_id === $user->id && $item->status === 'Dilaporkan';
        abort_unless($user->isAdmin() || $own, 403, 'Anda tidak berhak mengubah data ini.');
    }

    private function userRules(?Pemeliharaan $current = null): array
    {
        return [
            'aset_id' => [
                'required',
                'exists:aset,id',
                Rule::unique('pemeliharaan', 'aset_id')->ignore($current?->id),
            ],
            'tanggal' => ['required', 'date'],
            'keluhan' => ['required', 'string'],
        ];
    }

    private function userMessages(): array
    {
        return ['aset_id.unique' => self::PESAN_GANDA];
    }

    private function adminRules(): array
    {
        return [
            'tindakan' => ['nullable', 'string'],
            'status' => ['required', Rule::in(Pemeliharaan::STATUS)],
        ];
    }

    /** Aset yang belum punya laporan aktif (ditambah aset milik laporan yang sedang diedit). */
    private function asetList(?Pemeliharaan $current = null)
    {
        return Aset::query()
            ->where(function ($q) use ($current) {
                $q->doesntHave('pemeliharaan');
                if ($current) {
                    $q->orWhere('id', $current->aset_id);
                }
            })
            ->orderBy('kode_aset')
            ->get();
    }

    public function index()
    {
        $items = Pemeliharaan::with('aset')->latest('tanggal')->latest('id')->paginate(10);
        return view('pemeliharaan.index', compact('items'));
    }

    public function create()
    {
        abort_if(auth()->user()->isAdmin(), 403, 'Hanya user yang dapat membuat laporan pemeliharaan.');

        return view('pemeliharaan.create', ['asetList' => $this->asetList()]);
    }

    public function store(Request $request)
    {
        abort_if($request->user()->isAdmin(), 403, 'Hanya user yang dapat membuat laporan pemeliharaan.');

        $data = $request->validate($this->userRules(), $this->userMessages());
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'Dilaporkan';

        try {
            $pemeliharaan = Pemeliharaan::create($data);
        } catch (QueryException $e) {
            // Dua laporan untuk aset yang sama masuk bersamaan: indeks unik di database menolak yang kedua.
            if ((string) $e->getCode() === '23000') {
                return back()->withInput()->withErrors(['aset_id' => self::PESAN_GANDA]);
            }
            throw $e;
        }

        $pemeliharaan->aset->syncKondisi();

        return redirect()->route('pemeliharaan.index')->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function edit(Pemeliharaan $pemeliharaan)
    {
        $this->authorizeEdit($pemeliharaan);

        return view('pemeliharaan.edit', [
            'item' => $pemeliharaan->load('aset'),
            'asetList' => auth()->user()->isAdmin() ? collect() : $this->asetList($pemeliharaan),
        ]);
    }

    public function update(Request $request, Pemeliharaan $pemeliharaan)
    {
        $this->authorizeEdit($pemeliharaan);

        if ($request->user()->isAdmin()) {
            $pemeliharaan->update($request->validate($this->adminRules()));
            $pemeliharaan->aset->syncKondisi();
        } else {
            $oldAsetId = (int) $pemeliharaan->aset_id;
            $pemeliharaan->update($request->validate($this->userRules($pemeliharaan), $this->userMessages()));
            $pemeliharaan->load('aset');
            $pemeliharaan->aset->syncKondisi();

            if ($oldAsetId !== (int) $pemeliharaan->aset_id) {
                Aset::find($oldAsetId)?->syncKondisi();
            }
        }

        return redirect()->route('pemeliharaan.index')->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * "Hapus" = pindahkan ke Riwayat Laporan.
     * Admin: hanya laporan Selesai. User: laporan miliknya yang masih Dilaporkan, wajib beralasan.
     */
    public function destroy(Request $request, Pemeliharaan $pemeliharaan)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            abort_unless($pemeliharaan->status === 'Selesai', 403, 'Laporan hanya dapat dihapus jika status sudah Selesai.');
            $pemeliharaan->arsipkan($user, RiwayatLaporan::SELESAI);

            return redirect()->route('pemeliharaan.index')->with('success', 'Laporan dipindahkan ke Riwayat Laporan. Aset dapat dilaporkan kembali.');
        }

        $this->authorizeEdit($pemeliharaan);

        $validator = Validator::make($request->all(), [
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan.required' => 'Alasan penghapusan laporan wajib diisi.',
            'alasan.min' => 'Alasan penghapusan minimal 5 karakter.',
            'alasan.max' => 'Alasan penghapusan maksimal 500 karakter.',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first());
        }

        $pemeliharaan->arsipkan($user, RiwayatLaporan::DIBATALKAN, trim($validator->validated()['alasan']));

        return redirect()->route('pemeliharaan.index')->with('success', 'Laporan dibatalkan dan dicatat di Riwayat Laporan.');
    }
}
