<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PelanggaranMaster extends Model
{
    protected $table = 'pelanggaran_master';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'nama',
        'kategori',
        'tingkat',
        'poin',
    ];

    public function records(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'master_id', 'id');
    }
}
