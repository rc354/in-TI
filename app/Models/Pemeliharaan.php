<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pemeliharaan extends Model
{
    protected $table = 'pemeliharaan';

    public const STATUS = ['Dilaporkan', 'Diproses', 'Selesai'];

    protected $fillable = ['aset_id', 'user_id', 'tanggal', 'keluhan', 'tindakan', 'status'];

    protected $casts = ['tanggal' => 'date'];

    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * "Menghapus" laporan = memindahkannya ke Riwayat Laporan, lalu aset bisa dilaporkan lagi.
     *
     * @param string      $jenis  RiwayatLaporan::SELESAI atau RiwayatLaporan::DIBATALKAN
     * @param string|null $alasan Alasan pembatalan (wajib untuk pembatalan oleh User)
     */
    public function arsipkan(User $oleh, string $jenis, ?string $alasan = null): void
    {
        DB::transaction(function () use ($oleh, $jenis, $alasan) {
            $this->loadMissing(['aset', 'user']);
            $aset = $this->aset;

            RiwayatLaporan::create([
                'aset_id' => $aset?->id,
                'aset_kode' => $aset?->kode_aset ?? '-',
                'aset_nama' => $aset?->nama ?? '-',
                'pelapor_id' => $this->user?->id,
                'pelapor_nama' => $this->user?->name ?? '-',
                'tanggal_laporan' => $this->tanggal,
                'keluhan' => $this->keluhan,
                'tindakan' => $this->tindakan,
                'status_akhir' => $this->status,
                'jenis' => $jenis,
                'alasan' => $alasan,
                'diarsipkan_oleh' => $oleh->id,
                'diarsipkan_nama' => $oleh->name,
                'diarsipkan_at' => now(),
            ]);

            $this->delete();
            $aset?->syncKondisi();
        });
    }
}
