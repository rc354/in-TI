<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatLaporan extends Model
{
    protected $table = 'riwayat_laporan';

    public const SELESAI = 'Selesai';
    public const DIBATALKAN = 'Dibatalkan';

    protected $fillable = [
        'aset_id', 'aset_kode', 'aset_nama', 'pelapor_id', 'pelapor_nama', 'tanggal_laporan',
        'keluhan', 'tindakan', 'status_akhir', 'jenis', 'alasan',
        'diarsipkan_oleh', 'diarsipkan_nama', 'diarsipkan_at',
    ];

    protected $casts = [
        'tanggal_laporan' => 'date',
        'diarsipkan_at' => 'datetime',
    ];
}
