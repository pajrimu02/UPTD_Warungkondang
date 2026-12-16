<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratPupukItem extends Model
{
    protected $primaryKey = 'id_surat_pupuk_items';

    protected $fillable = [
        'surat_pupuk_id',
        'poktan_anggota_id',
        'nama_petani',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_ibu_kandung',
        'alamat',
        'subsektor',
        'musim',
    ];

    protected function casts(): array
    {
        return [
            'musim' => 'array',
            'tanggal_lahir' => 'date',
        ];
    }

    public function suratPupuk(): BelongsTo
    {
        return $this->belongsTo(SuratPupuk::class, 'surat_pupuk_id', 'id_surat_pupuks');
    }

    public function poktanAnggota(): BelongsTo
    {
        return $this->belongsTo(PoktanAnggota::class, 'poktan_anggota_id', 'id_poktan_anggotas');
    }
}