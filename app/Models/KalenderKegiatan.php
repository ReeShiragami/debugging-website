<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KalenderKegiatan extends Model
{
    protected $table = 'kalender_kegiatan';
    protected $primaryKey = 'tanggal';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'tanggal',
        'status',
        'keterangan',
        'diubah_oleh',
    ];
}
