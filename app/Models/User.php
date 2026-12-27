<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'gender_scope',
        'can_edit_calendar',
        'child_santri_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'can_edit_calendar' => 'boolean',
        ];
    }

    public function childSantri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'child_santri_id');
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(WalisantriAccessLog::class);
    }

    public function isPengurus(): bool
    {
        return in_array($this->role, ['pengurus_putra_1', 'pengurus_putra_2', 'pengurus_putri_1'], true);
    }

    public function isPengasuh(): bool
    {
        return $this->role === 'pengasuh';
    }

    public function isWalisantri(): bool
    {
        return $this->role === 'walisantri';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'pengasuh' => 'Pengasuh Pondok',
            'pengurus_putra_1' => 'Pengurus Putra 1',
            'pengurus_putra_2' => 'Pengurus Putra 2',
            'pengurus_putri_1' => 'Pengurus Putri 1',
            'walisantri' => 'Walisantri',
            default => 'Pengguna',
        };
    }

    public function scopeLabel(): string
    {
        return match ($this->gender_scope) {
            'putra' => 'Asrama Putra',
            'putri' => 'Asrama Putri',
            'all' => 'Putra & Putri',
            'child' => 'Wali Santri',
            default => '-',
        };
    }
}
