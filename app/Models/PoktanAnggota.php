<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PoktanAnggota extends Model
{
    protected $table = 'poktan_anggotas';

    protected $primaryKey = 'id_poktan_anggotas';

    protected $fillable = [
        'poktan_id',
        'user_id',
        'nama',
        'nik',
        'nomor_kk',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_ibu_kandung',
        'no_hp',
        'alamat',
        'luas_lahan_ha',
        'jabatan',
        'status',
        'dibantu_petugas',
        'file_ktp',
        'file_kk',
        'file_sppt',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'luas_lahan_ha' => 'decimal:2',
            'dibantu_petugas' => 'boolean',
        ];
    }

    public function poktan(): BelongsTo
    {
        return $this->belongsTo(Poktan::class, 'poktan_id', 'id_poktans');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_users');
    }

    public function suratPupukItems(): HasMany
    {
        return $this->hasMany(SuratPupukItem::class, 'poktan_anggota_id', 'id_poktan_anggotas');
    }
}