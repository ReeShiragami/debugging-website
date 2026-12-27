<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perpulangan extends Model
{
    protected $table = 'perpulangan';

    protected $fillable = [
        'santri_id',
        'tanggal_pulang',
        'rencana_kembali',
        'waktu_kembali',
        'keperluan',
        'status',
        'sudah_sowan',
        'bukti_foto_path',
        'diinput_oleh',
    ];

    protected $casts = [
        'tanggal_pulang' => 'date',
        'rencana_kembali' => 'date',
        'waktu_kembali' => 'date',
        'sudah_sowan' => 'boolean',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }
}
