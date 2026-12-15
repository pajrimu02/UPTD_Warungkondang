<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;

class EdukasiController extends Controller
{
    private function daftarArtikel()
    {
        return collect([
            [
                'judul' => 'Panduan Pendaftaran & Pengajuan SK Kelompok Tani (Poktan)',
                'slug' => 'panduan-pengajuan-poktan',
                'konten' => "1. Ketua Poktan membuat pengajuan baru dengan memilih desa dan mengisi alamat sekretariat.\n2. Bagikan kode undangan 6 karakter kepada seluruh anggota untuk melengkapi biodata (NIK, No. KK, Nama Ibu Kandung) serta mengunggah KTP, KK, dan SPPT sawah.\n3. Pastikan total luas lahan tidak melebihi batas Luas Baku Sawah (LBS) desa, lalu kunci daftar anggota dan ajukan verifikasi ke UPTD.",
                'gambar' => null,
                'created_at' => Carbon::now(),
            ],
            [
                'judul' => 'Tata Cara Pengajuan Pupuk Bersubsidi (e-RDKK)',
                'slug' => 'tata-cara-pengajuan-erdkk',
                'konten' => "1. Pastikan status Poktan sudah disetujui dan memiliki Nomor SK resmi.\n2. Pengurus Poktan memilih kios penyalur resmi, mengisi nama penyuluh dan gapoktan, lalu menentukan kebutuhan pupuk Urea dan NPK pada Musim Tanam 1 hingga 3 sesuai luas lahan SPPT masing-masing anggota.\n3. Setelah diverifikasi dan ditandatangani Kasubbag TU, surat rekomendasi dapat langsung diunduh.",
                'gambar' => null,
                'created_at' => Carbon::now(),
            ],
            [
                'judul' => 'Syarat & Prosedur Surat Rekomendasi BBM Solar Pertanian',
                'slug' => 'prosedur-surat-rekomendasi-solar',
                'konten' => "1. Lengkapi biodata akun pemohon (NIK, alamat, nomor HP, jenis usaha).\n2. Siapkan dokumen KTP, Surat Keterangan Usaha (SKU) dari desa, dan foto alat/mesin pertanian.\n3. Masukkan spesifikasi mesin, jam penggunaan per hari, dan hari operasi per minggu secara akurat karena sistem akan menghitung tingkat kelayakan usulan secara otomatis.",
                'gambar' => null,
                'created_at' => Carbon::now(),
            ],
        ])->map(fn ($item) => (object) $item);
    }

    public function index()
    {
        $data = $this->daftarArtikel();

        return view('public.edukasi', compact('data'));
    }

    public function show(string $slug)
    {
        $artikel = $this->daftarArtikel()->firstWhere('slug', $slug);
        abort_if(! $artikel, 404);

        return view('public.edukasi-detail', compact('artikel'));
    }
}