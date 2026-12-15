<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;

class StokKuotaController extends Controller
{
    public function index()
    {
        $data = collect([
            [
                'jenis' => 'pupuk',
                'judul' => 'Alokasi Pupuk Bersubsidi (Urea & NPK Phonska)',
                'isi' => 'Penyaluran pupuk bersubsidi dilakukan melalui kios pengecer resmi sesuai alokasi e-RDKK masing-masing Kelompok Tani yang telah disetujui UPTD Pertanian Warungkondang.',
                'periode' => 'Tahun Anggaran ' . date('Y'),
                'created_at' => Carbon::now(),
            ],
            [
                'jenis' => 'solar',
                'judul' => 'Kuota & Ketentuan BBM Solar Bersubsidi Alsintan',
                'isi' => 'Alokasi volume BBM Solar dihitung berdasarkan jenis, jumlah, daya mesin pertanian, serta lama jam operasi per minggu dan berlaku maksimal 3 bulan sejak diterbitkan.',
                'periode' => 'Berlaku Berkala',
                'created_at' => Carbon::now(),
            ],
        ])->map(fn ($item) => (object) $item);

        return view('public.stok-kuota', compact('data'));
    }
}