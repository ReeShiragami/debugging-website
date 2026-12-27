<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'nama',
        'short_nama',
        'waktu',
        'metode',
        'urutan',
    ];

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'kegiatan_id', 'id');
    }
}
