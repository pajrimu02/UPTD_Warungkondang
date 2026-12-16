<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Desa extends Model
{
    protected $primaryKey = 'id_desas';

    protected $fillable = [
        'nama',
        'kode_desa',
        'luas_baku_sawah_ha',
    ];

    protected function casts(): array
    {
        return [
            'luas_baku_sawah_ha' => 'decimal:2',
        ];
    }

    public function poktans(): HasMany
    {
        return $this->hasMany(Poktan::class, 'desa_id', 'id_desas');
    }

    public function batasHa(): ?float
    {
        $lbs = (float) $this->luas_baku_sawah_ha;
        if ($lbs > 0) {
            return $lbs;
        }

        $bawaan = (float) config('uptd.default_lbs_desa_ha', 0);

        return $bawaan > 0 ? $bawaan : null;
    }

    public function memakaiBatasBawaan(): bool
    {
        return (float) $this->luas_baku_sawah_ha <= 0 && $this->batasHa() !== null;
    }

    public function terpakaiHa(): float
    {
        return (float) Poktan::where('desa_id', $this->id_desas)
            ->where('status', 'disetujui')
            ->sum('luas_lahan_ha');
    }

    public function sisaHa(): float
    {
        return max(0, ($this->batasHa() ?? 0) - $this->terpakaiHa());
    }
}