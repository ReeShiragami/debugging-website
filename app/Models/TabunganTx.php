<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TabunganTx extends Model
{
    protected $table = 'tabungan_tx';

    protected $fillable = [
        'santri_id',
        'tanggal',
        'jenis',
        'jumlah',
        'saldo_setelahnya',
        'catatan',
        'diinput_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
        'saldo_setelahnya' => 'integer',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }
}
