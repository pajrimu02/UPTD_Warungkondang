<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class PelayananController extends Controller
{
    public function index()
    {
        $daftarLayanan = collect([
            [
                'nama_layanan' => 'Pembentukan & Pengukuhan Kelompok Tani (Poktan)',
                'slug' => 'kelompok-tani',
                'deskripsi' => 'Pendaftaran kelompok tani baru, pendataan anggota beserta luas lahan berdasarkan SPPT sawah, dan penerbitan SK pengukuhan Poktan.',
                'icon' => 'bi-people-fill',
                'urutan' => 1,
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Rekomendasi Pupuk Bersubsidi (e-RDKK)',
                'slug' => 'pupuk-bersubsidi',
                'deskripsi' => 'Penyusunan dan verifikasi Rencana Definitif Kebutuhan Kelompok (RDKK) pupuk bersubsidi musim tanam MT-1 hingga MT-3.',
                'icon' => 'bi-box-seam-fill',
                'urutan' => 2,
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Surat Rekomendasi BBM Solar Pertanian',
                'slug' => 'rekomendasi-solar',
                'deskripsi' => 'Penerbitan surat rekomendasi pembelian Jenis BBM Tertentu (JBT) Solar bersubsidi untuk alat dan mesin pertanian sesuai kapasitas operasi.',
                'icon' => 'bi-fuel-pump-fill',
                'urutan' => 3,
                'aktif' => true,
            ],
        ])->map(fn ($item) => (object)$item);

        return view('public.pelayanan', compact('daftarLayanan'));
    }
}