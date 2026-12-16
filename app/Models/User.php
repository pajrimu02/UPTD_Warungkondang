<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_users';

    protected $fillable = [
        'name',
        'nik',
        'no_hp',
        'alamat',
        'konsumen_pengguna',
        'jenis_usaha',
        'nama_kapal',
        'email',
        'password',
        'role',
        'aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function poktanAnggota(): HasOne
    {
        return $this->hasOne(PoktanAnggota::class, 'user_id', 'id_users');
    }

    public function suratSolars(): HasMany
    {
        return $this->hasMany(SuratSolar::class, 'user_id', 'id_users');
    }

    public function suratPupuks(): HasMany
    {
        return $this->hasMany(SuratPupuk::class, 'user_id', 'id_users');
    }

    public function poktanDisetujui(): ?Poktan
    {
        $anggota = $this->poktanAnggota()
            ->where('status', '!=', 'nonaktif')
            ->with(['poktan' => fn ($q) => $q->with('desa')->where('status', 'disetujui')])
            ->first();

        return $anggota?->poktan ?? $this->poktanPengelola();
    }

    public function poktanPengelola(): ?Poktan
    {
        return Poktan::with('desa')
            ->where('status', 'disetujui')
            ->where(function ($q) {
                $q->where('diajukan_oleh', $this->id_users);
                if ($this->nik) {
                    $q->orWhereHas('anggota', fn ($a) => $a->where('jabatan', 'ketua')->where('nik', $this->nik));
                }
            })
            ->latest()
            ->first();
    }
}