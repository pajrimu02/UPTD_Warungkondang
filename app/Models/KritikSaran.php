<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KritikSaran extends Model
{
    protected $table = 'kritik_sarans';

    protected $fillable = [
        'user_id',
        'nama_pengirim',
        'email_pengirim',
        'kategori',
        'rating',
        'isi',
        'status',
        'tanggapan_admin',
        'ditanggapi_pada',
    ];

    protected $casts = [
        'rating' => 'integer',
        'ditanggapi_pada' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
