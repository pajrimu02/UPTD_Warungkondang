<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;

class InformasiController extends Controller
{
    public function index()
    {
        $data = collect([
            [
                'judul' => 'Ketentuan Penggunaan Surat Rekomendasi BBM Solar Bersubsidi',
                'isi' => 'Surat rekomendasi pembelian BBM Solar bersubsidi hanya diperuntukkan bagi kegiatan usaha pertanian/alsintan sesuai data pengajuan dan dilarang keras diperjualbelikan kembali.',
                'kategori' => 'Solar',
                'created_at' => Carbon::now(),
            ],
            [
                'judul' => 'Persyaratan Penebusan Pupuk Bersubsidi di Kios Resmi',
                'isi' => 'Petani penerima pupuk bersubsidi wajib tergabung dalam Kelompok Tani yang telah terdaftar, memiliki KTP elektronik, dan mengajukan usulan melalui mekanisme e-RDKK.',
                'kategori' => 'Pupuk',
                'created_at' => Carbon::now(),
            ],
            [
                'judul' => 'Jam Pelayanan Administrasi UPTD Pertanian Warungkondang',
                'isi' => 'Pelayanan tatap muka dan pengambilan berkas bertanda tangan dilaksanakan setiap hari kerja Senin–Jumat pukul 08.00–15.30 WIB di kantor UPTD Pertanian Warungkondang.',
                'kategori' => 'Umum',
                'created_at' => Carbon::now(),
            ],
        ])->map(fn ($item) => (object) $item);

        return view('public.informasi', compact('data'));
    }
}