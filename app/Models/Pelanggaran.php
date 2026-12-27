<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelanggaran extends Model
{
    protected $table = 'pelanggaran';

    protected $fillable = [
        'santri_id',
        'tanggal',
        'master_id',
        'kegiatan_id',
        'kategori',
        'jenis',
        'tingkat',
        'poin',
        'catatan',
        'pencatat',
        'tahun_ajaran',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'poin' => 'integer',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function master(): BelongsTo
    {
        return $this->belongsTo(PelanggaranMaster::class, 'master_id', 'id');
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id', 'id');
    }
}
