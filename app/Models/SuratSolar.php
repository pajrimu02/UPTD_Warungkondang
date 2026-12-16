<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratSolar extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_surat_solars';

    protected $fillable = [
        'user_id', 'poktan_id', 'nama_pemohon', 'nik', 'alamat', 'no_hp',
        'status_konsumen', 'jenis_usaha', 'nama_kapal',
        'jenis_alat_mesin', 'fungsi_alat_mesin', 'jumlah_alat_mesin', 'daya_alat_mesin',
        'lama_penggunaan', 'lama_operasi',
        'usulan_volume_konsumsi', 'volume_periode', 'estimasi_sisa_liter',
        'file_ktp', 'file_sku', 'file_foto_mesin',
        'status', 'catatan_admin', 'nomor_surat', 'file_surat_resmi',
        'spk_skor', 'spk_label',
        'disetujui_oleh', 'disetujui_at',
        'ttd_dikirim_at', 'ttd_kembali_at', 'diserahkan_at',
        'alokasi_volume', 'tempat_pengambilan', 'nomor_penyalur',
        'alamat_penyalur', 'alat_pembelian', 'berlaku_sampai',
    ];

    protected function casts(): array
    {
        return [
            'disetujui_at' => 'datetime',
            'ttd_dikirim_at' => 'datetime',
            'ttd_kembali_at' => 'datetime',
            'diserahkan_at' => 'datetime',
            'berlaku_sampai' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_users');
    }

    public function poktan(): BelongsTo
    {
        return $this->belongsTo(Poktan::class, 'poktan_id', 'id_poktans');
    }

    public function disetujuiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh', 'id_users');
    }

    public static function hitungSkorKelayakan(int $userId, array $fileFields, array $atribut = [], ?int $excludeId = null): array
    {
        $alasan = [];

        // C1: Kelengkapan Dokumen (Bobot 0.30)
        $totalFile = count($fileFields);
        $terisi = count(array_filter($fileFields));
        $r1 = $totalFile > 0 ? ($terisi / $totalFile) : 0.0;
        if ($r1 < 1.0) {
            $alasan[] = "Dokumen lampiran belum lengkap ({$terisi}/{$totalFile} berkas).";
        }

        // C2: Kewajaran Usulan Konsumsi vs Kapasitas Operasi Mesin (Bobot 0.35)
        $periode = $atribut['volume_periode'] ?? 'minggu';
        $faktor = ['minggu' => 1, 'bulan' => 1 / 4, 'tiga_bulan' => 1 / 13][$periode] ?? 1;
        $usulanMinggu = (float) ($atribut['usulan_volume_konsumsi'] ?? 0) * $faktor;

        $jumlahMesin = max(1, (int) ($atribut['jumlah_alat_mesin'] ?? 1));
        $jamPerHari = (float) ($atribut['lama_penggunaan'] ?? 0);
        $hariPerMinggu = (float) ($atribut['lama_operasi'] ?? 0);

        $batasWajarMinggu = ($jamPerHari > 0 && $hariPerMinggu > 0)
            ? ($jumlahMesin * $jamPerHari * $hariPerMinggu * 1.5)
            : ($jumlahMesin * 30.0);

        if ($usulanMinggu <= 0) {
            $r2 = 0.0;
            $alasan[] = 'Usulan volume konsumsi BBM bernilai 0 liter.';
        } elseif ($usulanMinggu <= $batasWajarMinggu) {
            $r2 = 1.0;
        } else {
            $r2 = max(0.2, round($batasWajarMinggu / $usulanMinggu, 4));
            $alasan[] = 'Usulan ('.round($usulanMinggu, 1).' L/minggu) melebihi estimasi kapasitas operasi mesin ('.round($batasWajarMinggu, 1).' L/minggu).';
        }

        // C3: Status Kepatuhan & Pengajuan Aktif/Berjalan (Bobot 0.20)
        $queryAktif = self::where('user_id', $userId)
            ->when($excludeId, fn ($q) => $q->where('id_surat_solars', '!=', $excludeId))
            ->where(function ($q) {
                $q->whereIn('status', ['diajukan', 'diproses'])
                    ->orWhere(function ($q2) {
                        $q2->where('status', 'diterima')
                            ->whereDate('berlaku_sampai', '>=', now()->toDateString());
                    });
            });

        $suratAktif = $queryAktif->latest()->first();
        $sisaLiter = (float) ($atribut['estimasi_sisa_liter'] ?? 0);

        if ($suratAktif) {
            $r3 = 0.00;
            $ketStatus = $suratAktif->status === 'diterima'
                ? 'masih berlaku s.d. '.$suratAktif->berlaku_sampai?->format('d/m/Y')
                : 'status masih "'.$suratAktif->status.'"';
            $alasan[] = "Terdeteksi pengajuan ganda: pemohon memiliki surat lain (#{$suratAktif->id_surat_solars}, {$ketStatus}).";
        } elseif ($usulanMinggu > 0 && $sisaLiter > ($usulanMinggu * 0.5)) {
            $r3 = 0.65;
            $alasan[] = 'Estimasi sisa stok BBM sebelumnya masih cukup besar ('.round($sisaLiter, 1).' liter).';
        } else {
            $r3 = 1.00;
        }

        // C4: Status Kelembagaan Poktan (Bobot 0.15)
        $r4 = ! empty($atribut['poktan_id']) ? 1.00 : 0.75;
        if (empty($atribut['poktan_id'])) {
            $alasan[] = 'Pengajuan jalur perorangan/mandiri (non-Poktan).';
        }

        // Nilai Preferensi SAW
        $preferensi = ($r1 * 0.30) + ($r2 * 0.35) + ($r3 * 0.20) + ($r4 * 0.15);
        $totalSkor = (int) round($preferensi * 100);

        $label = match (true) {
            $totalSkor >= 80 => 'layak',
            $totalSkor >= 55 => 'perlu_ditinjau',
            default => 'tidak_layak',
        };

        return [
            'skor' => $totalSkor,
            'label' => $label,
            'alasan' => $alasan,
            'kriteria' => [
                ['kode' => 'C1', 'nama' => 'Kelengkapan Dokumen (30%)', 'nilai' => round($r1 * 100)],
                ['kode' => 'C2', 'nama' => 'Kewajaran Volume vs Mesin (35%)', 'nilai' => round($r2 * 100)],
                ['kode' => 'C3', 'nama' => 'Kepatuhan / Tidak Ganda (20%)', 'nilai' => round($r3 * 100)],
                ['kode' => 'C4', 'nama' => 'Kelembagaan Poktan (15%)', 'nilai' => round($r4 * 100)],
            ],
        ];
    }

    public function rincianSpk(): array
    {
        return self::hitungSkorKelayakan(
            $this->user_id,
            [$this->file_ktp, $this->file_sku, $this->file_foto_mesin],
            $this->toArray(),
            $this->id_surat_solars
        );
    }

    public static function generateNomorSurat(): string
    {
        $bulanRomawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        $bulan = $bulanRomawi[now()->month];
        $tahun = now()->year;

        $urutan = self::whereNotNull('nomor_surat')
            ->whereYear('disetujui_at', $tahun)
            ->whereMonth('disetujui_at', now()->month)
            ->count() + 1;

        $nomorUrut = str_pad($urutan, 3, '0', STR_PAD_LEFT);

        return "{$nomorUrut}/REK-SOLAR/UPTD-WRK/{$bulan}/{$tahun}";
    }

    public function isianOtomatis(): array
    {
        $faktor = ['minggu' => 1, 'bulan' => 1 / 4, 'tiga_bulan' => 1 / 13][$this->volume_periode] ?? 1;

        $terakhir = self::where('id_surat_solars', '!=', $this->id_surat_solars)
            ->where('status', 'diterima')
            ->whereNotNull('nomor_penyalur')
            ->orderByRaw('user_id = ? desc', [$this->user_id])
            ->latest('disetujui_at')
            ->first();

        return [
            'alokasi_volume' => round((float) $this->usulan_volume_konsumsi * $faktor),
            'tempat_pengambilan' => $terakhir?->tempat_pengambilan ?? config('uptd.default_tempat_pengambilan'),
            'nomor_penyalur' => $terakhir?->nomor_penyalur ?? config('uptd.default_nomor_penyalur'),
            'alamat_penyalur' => $terakhir?->alamat_penyalur ?? config('uptd.default_alamat_penyalur'),
            'alat_pembelian' => $terakhir?->alat_pembelian ?? config('uptd.default_alat_pembelian'),
            'berlaku_sampai' => now()->addMonths((int) config('uptd.masa_berlaku_bulan', 3))->format('Y-m-d'),
        ];
    }
}