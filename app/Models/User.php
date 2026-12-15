<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
        return $this->hasOne(PoktanAnggota::class, 'user_id')
            ->where('status', '!=', 'nonaktif')
            ->latestOfMany();
    }

    public function poktan(): HasOneThrough
    {
        return $this->hasOneThrough(
            Poktan::class,
            PoktanAnggota::class,
            'user_id',   // FK di tabel poktan_anggotas
            'id',        // PK di tabel poktans
            'id',        // PK di tabel users
            'poktan_id'  // FK di tabel poktan_anggotas menuju poktans
        )->where('poktan_anggotas.status', '!=', 'nonaktif');
    }

    public function suratSolars(): HasMany
    {
        return $this->hasMany(SuratSolar::class, 'user_id');
    }

    public function suratPupuks(): HasMany
    {
        return $this->hasMany(SuratPupuk::class, 'user_id');
    }

    public function poktanDisetujui(): ?Poktan
    {
        $p = $this->poktan()->with('desa')->where('poktans.status', 'disetujui')->first();

        return $p ?? $this->poktanPengelola();
    }

    public function poktanPengelola(): ?Poktan
    {
        return Poktan::with('desa')
            ->where('status', 'disetujui')
            ->where(function ($q) {
                $q->where('diajukan_oleh', $this->id);
                if ($this->nik) {
                    $q->orWhereHas('anggota', fn ($a) => $a->where('jabatan', 'ketua')->where('nik', $this->nik));
                }
            })
            ->latest()
            ->first();
    }
}