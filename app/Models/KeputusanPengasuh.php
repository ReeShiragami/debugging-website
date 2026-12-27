<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeputusanPengasuh extends Model
{
    protected $table = 'keputusan_pengasuh';

    protected $fillable = [
        'santri_id',
        'judul',
        'subjudul',
        'tipe',
        'status',
        'catatan_keputusan',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }
}
