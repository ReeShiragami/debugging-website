<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Santri extends Model
{
    protected $table = 'santri';

    protected $fillable = [
        'kode_kartu',
        'nama',
        'gender',
        'jenjang',
        'kelas_diniyah',
        'is_tahfidz',
        'tahfidz_group',
        'kamar',
        'tanggal_lahir',
        'desa',
        'kecamatan',
        'nama_wali',
        'telepon_wali',
        'akun_walisantri',
        'kategori',
        'status',
        'tahun_masuk',
    ];

    protected $casts = [
        'is_tahfidz' => 'boolean',
        'tanggal_lahir' => 'date',
    ];

    /**
     * Isolasi data putra/putri dan walisantri WAJIB ditegakkan di sisi server.
     */
    public function scopeForUser(Builder $query, User $user): Builder
    {
        return match ($user->gender_scope) {
            'all' => $query,
            'child' => $query->where('id', $user->child_santri_id),
            default => $query->where('gender', $user->gender_scope),
        };
    }

    public static function generateKodeKartu(int $id, string $gender): string
    {
        $prefix = $gender === 'putri' ? 'AR-PI' : 'AR-PA';
        $check = (($id * 37 + ($gender === 'putri' ? 19 : 7)) % 90) + 10;
        return sprintf('%s-%04d-%d', $prefix, $id, $check);
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function perizinan(): HasMany
    {
        return $this->hasMany(Perizinan::class);
    }

    public function perpulangan(): HasMany
    {
        return $this->hasMany(Perpulangan::class);
    }

    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class);
    }

    public function tabungan(): HasMany
    {
        return $this->hasMany(TabunganTx::class);
    }
}
