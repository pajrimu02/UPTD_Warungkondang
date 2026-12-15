<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $daftarLayanan = collect([
            [
                'nama_layanan' => 'Pembentukan & Pembinaan Kelompok Tani',
                'slug' => 'kelompok-tani',
                'deskripsi' => 'Pendaftaran kelompok tani baru, pendataan anggota berdasarkan luas baku sawah (SPPT), serta penerbitan SK pengukuhan Poktan.',
                'icon' => 'bi-people-fill',
                'urutan' => 1,
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Rekomendasi Pupuk Bersubsidi (e-RDKK)',
                'slug' => 'pupuk-bersubsidi',
                'deskripsi' => 'Pengajuan rencana definitif kebutuhan kelompok (RDKK) pupuk bersubsidi musim tanam MT-1 hingga MT-3.',
                'icon' => 'bi-box-seam-fill',
                'urutan' => 2,
                'aktif' => true,
            ],
            [
                'nama_layanan' => 'Rekomendasi BBM Solar Pertanian',
                'slug' => 'rekomendasi-solar',
                'deskripsi' => 'Penerbitan surat rekomendasi pembelian Jenis BBM Tertentu (JBT) Solar bersubsidi untuk alat dan mesin pertanian.',
                'icon' => 'bi-fuel-pump-fill',
                'urutan' => 3,
                'aktif' => true,
            ],
        ])->map(fn ($item) => (object) $item);

        $infoTerbaru = collect([
            [
                'jenis' => 'pupuk',
                'judul' => 'Alokasi Pupuk Bersubsidi Urea & NPK Phonska',
                'isi' => 'Penyaluran pupuk bersubsidi dilakukan melalui kios resmi sesuai daftar e-RDKK yang telah diverifikasi dan disetujui UPTD Pertanian Warungkondang.',
                'periode' => 'Tahun Anggaran ' . date('Y'),
                'created_at' => Carbon::now(),
            ],
            [
                'jenis' => 'solar',
                'judul' => 'Ketentuan Surat Rekomendasi BBM Solar Alsintan',
                'isi' => 'Surat rekomendasi BBM bersubsidi berlaku maksimal 3 bulan sejak diterbitkan dan wajib digunakan sesuai kapasitas operasional alat/mesin pertanian yang terdaftar.',
                'periode' => 'Berlaku Berkala',
                'created_at' => Carbon::now(),
            ],
        ])->map(fn ($item) => (object) $item);

        $edukasiTerbaru = collect([
            [
                'judul' => 'Panduan Pengajuan e-RDKK Pupuk Bersubsidi',
                'slug' => 'panduan-pengajuan-erdkk',
                'konten' => 'Pastikan setiap anggota kelompok tani telah melengkapi data NIK, Nomor KK, nama ibu kandung, serta dokumen SPPT sawah yang sah sebelum mengajukan permohonan pupuk bersubsidi.',
                'gambar' => null,
                'created_at' => Carbon::now(),
            ],
            [
                'judul' => 'Syarat Pengajuan Surat Rekomendasi BBM Solar Pertanian',
                'slug' => 'syarat-surat-rekomendasi-solar',
                'konten' => 'Lampirkan KTP pemohon, Surat Keterangan Usaha (SKU) dari desa, serta foto alat atau mesin pertanian yang digunakan sebagai dasar perhitungan kebutuhan volume BBM.',
                'gambar' => null,
                'created_at' => Carbon::now(),
            ],
        ])->map(fn ($item) => (object) $item);

        return view('public.home', compact('daftarLayanan', 'infoTerbaru', 'edukasiTerbaru'));
    }

    public function tentangKami()
    {
        return view('public.tentang');
    }

    public function hubungiKami()
    {
        return view('public.hubungi');
    }
}