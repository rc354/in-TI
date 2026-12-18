<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabelAset extends Model
{
    protected $table = 'label_aset';

    public const DIBUAT = 'Dibuat';
    public const TERPASANG = 'Terpasang';

    protected $fillable = ['aset_id', 'status', 'data', 'dibuat_oleh', 'dibuat_at', 'dipasang_oleh', 'dipasang_at'];

    protected $casts = [
        'data' => 'array',
        'dibuat_at' => 'datetime',
        'dipasang_at' => 'datetime',
    ];

    public function aset()
    {
        return $this->belongsTo(Aset::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function pemasang()
    {
        return $this->belongsTo(User::class, 'dipasang_oleh');
    }
}
