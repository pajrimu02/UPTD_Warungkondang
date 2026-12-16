<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poktan extends Model
{
    protected $primaryKey = 'id_poktans';

    protected $fillable = [
        'desa_id',
        'diajukan_oleh',
        'disetujui_oleh',
        'nama_kelompok',
        'nama_ketua',
        'jumlah_anggota',
        'luas_lahan_ha',
        'alamat',
        'kode_undangan',
        'status',
        'nomor_sk',
        'file_sk_resmi',
        'catatan_admin',
        'dikunci_at',
        'disetujui_at',
        'ttd_dikirim_at',
        'ttd_kembali_at',
        'diserahkan_at',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_anggota' => 'integer',
            'luas_lahan_ha' => 'decimal:2',
            'dikunci_at' => 'datetime',
            'disetujui_at' => 'datetime',
            'ttd_dikirim_at' => 'datetime',
            'ttd_kembali_at' => 'datetime',
            'diserahkan_at' => 'datetime',
        ];
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class, 'desa_id', 'id_desas');
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(PoktanAnggota::class, 'poktan_id', 'id_poktans');
    }

    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh', 'id_users');
    }

    public function disetujuiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh', 'id_users');
    }

    public function suratSolars(): HasMany
    {
        return $this->hasMany(SuratSolar::class, 'poktan_id', 'id_poktans');
    }

    public function suratPupuks(): HasMany
    {
        return $this->hasMany(SuratPupuk::class, 'poktan_id', 'id_poktans');
    }

    public static function buatKode(): string
    {
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $kode = '';
            for ($i = 0; $i < 6; $i++) {
                $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
            }
        } while (static::where('kode_undangan', $kode)->exists());

        return $kode;
    }

    public static function generateNomorSK(): string
    {
        $romawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];

        $urutan = self::whereNotNull('nomor_sk')
            ->whereYear('disetujui_at', now()->year)
            ->whereMonth('disetujui_at', now()->month)
            ->count() + 1;

        return str_pad($urutan, 3, '0', STR_PAD_LEFT).'/SK-POKTAN/UPTD-WRK/'.$romawi[now()->month].'/'.now()->year;
    }
}