<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';

    public const DEFAULTS = [
        ['nama' => 'Server', 'kode_prefix' => 'SRV'],
        ['nama' => 'Switch', 'kode_prefix' => 'SW'],
        ['nama' => 'Router', 'kode_prefix' => 'RT'],
        ['nama' => 'Access Point', 'kode_prefix' => 'AP'],
        ['nama' => 'PC / Laptop', 'kode_prefix' => 'PC'],
        ['nama' => 'Printer', 'kode_prefix' => 'PRT'],
        ['nama' => 'Proyektor', 'kode_prefix' => 'PRJ'],
    ];

    protected $fillable = ['nama', 'kode_prefix'];

    /**
     * Normalisasi prefix kode aset menjadi huruf kapital tanpa tanda hubung di ujung.
     */
    public static function normalizePrefix(string $prefix): string
    {
        return strtoupper(trim($prefix, " \t\n\r\0\x0B-"));
    }

    public function aset()
    {
        return $this->hasMany(Aset::class, 'kategori', 'nama');
    }
}
