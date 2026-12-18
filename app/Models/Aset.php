<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Aset extends Model
{
    protected $table = 'aset';

    public const KONDISI = ['Baik', 'Dalam Perbaikan', 'Rusak'];

    protected $fillable = ['kode_aset', 'nama', 'kategori', 'merek', 'kondisi', 'tanggal_beli', 'lokasi_id', 'keterangan'];

    protected $casts = ['tanggal_beli' => 'date'];

    /**
     * Sinkronkan kondisi aset berdasarkan status laporan pemeliharaan yang masih aktif.
     */
    public function syncKondisi(): void
    {
        $active = $this->pemeliharaan()
            ->whereIn('status', ['Dilaporkan', 'Diproses'])
            ->latest('tanggal')
            ->latest('id')
            ->first();

        $kondisi = match ($active?->status) {
            'Diproses' => 'Dalam Perbaikan',
            'Dilaporkan' => 'Rusak',
            default => 'Baik',
        };

        if ($this->kondisi !== $kondisi) {
            $this->update(['kondisi' => $kondisi]);
        }
    }

    /**
     * Menghasilkan kode aset otomatis berikutnya berdasarkan prefix kategori (misal: SRV-001, KBD-001).
     */
    public static function generateNextKode(string $prefix, ?Collection $existingCodes = null): string
    {
        $prefix = Kategori::normalizePrefix($prefix);
        $codes = $existingCodes ?? self::where('kode_aset', 'like', $prefix . '-%')->pluck('kode_aset');

        $pattern = '/^' . preg_quote($prefix, '/') . '-(\d+)$/i';
        $max = 0;

        foreach ($codes as $code) {
            if (preg_match($pattern, (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $max) {
                    $max = $num;
                }
            }
        }

        $next = $max + 1;
        $used = $codes->map(fn ($c) => strtoupper((string) $c))->flip();

        do {
            $candidate = $prefix . '-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $next++;
        } while ($used->has($candidate));

        return $candidate;
    }

    /**
     * Isi label yang saat ini seharusnya tercetak (dibandingkan dengan salinan di label_aset).
     */
    public function labelData(): array
    {
        $lokasi = $this->lokasi;

        return [
            'kode' => $this->kode_aset,
            'nama' => $this->nama,
            'kategori' => $this->kategori,
            'merek' => $this->merek ?: null,
            'tanggal_beli' => $this->tanggal_beli?->format('Y-m-d'),
            'lokasi' => $lokasi ? $lokasi->nama_lokasi . ' - ' . $lokasi->gedung : null,
        ];
    }

    /**
     * Status label: belum | dibuat | terpasang | ulang (data aset berubah setelah label dibuat).
     */
    public function labelState(): string
    {
        $label = $this->label;

        if (! $label) {
            return 'belum';
        }

        if ($label->data != $this->labelData()) {
            return 'ulang';
        }

        return $label->status === LabelAset::TERPASANG ? 'terpasang' : 'dibuat';
    }

    public function label()
    {
        return $this->hasOne(LabelAset::class);
    }

    public function kategoriRef()
    {
        return $this->belongsTo(Kategori::class, 'kategori', 'nama');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function pemeliharaan()
    {
        return $this->hasMany(Pemeliharaan::class);
    }
}
