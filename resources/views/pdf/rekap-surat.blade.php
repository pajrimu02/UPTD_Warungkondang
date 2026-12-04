<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Surat Rekomendasi {{ $tahun }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #111; }
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 16px; }
        .kop h2 { margin: 0; font-size: 13px; text-transform: uppercase; }
        .kop p { margin: 2px 0 0; font-size: 9.5px; }
        .judul { text-align: center; margin-bottom: 14px; }
        .judul h3 { margin: 0; font-size: 12px; text-decoration: underline; }
        .judul p { margin: 4px 0 0; font-size: 10px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data th, table.data td { border: 1px solid #333; padding: 6px 8px; }
        table.data th { background-color: #EAF2EC; text-align: center; }
        .right { text-align: right; }
        .center { text-align: center; }
        .ttd { width: 100%; margin-top: 28px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    @php
        $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $total = fn ($k) => array_sum(array_column($rekap, $k));
        $labelJenis = $jenis === 'solar' ? 'BBM Tertentu (Solar Pertanian)' : 'Pupuk Bersubsidi';
    @endphp

    <div class="kop">
        <h2>Pemerintah Kabupaten Cianjur</h2>
        <h2>Dinas Tanaman Pangan, Hortikultura, Perkebunan dan Ketahanan Pangan</h2>
        <h2>UPTD Pelayanan Pertanian Kecamatan Warungkondang</h2>
        <p>Kecamatan Warungkondang, Kabupaten Cianjur, Jawa Barat</p>
    </div>

    <div class="judul">
        <h3>LAPORAN REKAPITULASI SURAT REKOMENDASI {{ strtoupper($labelJenis) }}</h3>
        <p>Tahun Anggaran {{ $tahun }} · Tujuan Laporan: Dinas TPHPKP Kabupaten Cianjur</p>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th width="6%">No</th>
                <th>Bulan</th>
                <th width="13%">Diajukan</th>
                <th width="13%">Diproses</th>
                <th width="13%">Diterima</th>
                <th width="13%">Ditolak</th>
                @if ($jenis === 'solar')
                    <th width="18%">Liter Diterima</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($rekap as $b => $r)
                <tr>
                    <td class="center">{{ $b }}</td>
                    <td>{{ $namaBulan[$b] }}</td>
                    <td class="right">{{ $r['diajukan'] }}</td>
                    <td class="right">{{ $r['diproses'] }}</td>
                    <td class="right">{{ $r['diterima'] }}</td>
                    <td class="right">{{ $r['ditolak'] }}</td>
                    @if ($jenis === 'solar')
                        <td class="right">{{ number_format($r['liter'], 0, ',', '.') }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #F5F3EC; font-weight: bold;">
                <td colspan="2" class="center">TOTAL TAHUN {{ $tahun }}</td>
                <td class="right">{{ $total('diajukan') }}</td>
                <td class="right">{{ $total('diproses') }}</td>
                <td class="right">{{ $total('diterima') }}</td>
                <td class="right">{{ $total('ditolak') }}</td>
                @if ($jenis === 'solar')
                    <td class="right">{{ number_format($total('liter'), 0, ',', '.') }}</td>
                @endif
            </tr>
        </tfoot>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>Kepala UPTD Pelayanan Pertanian<br>Kecamatan Warungkondang<br><br><br><br>
                <strong>_____________________________</strong>
            </td>
            <td>
                Warungkondang, {{ now()->translatedFormat('d F Y') }}<br>Kepala Sub Bagian Tata Usaha<br><br><br><br>
                <strong>_____________________________</strong>
            </td>
        </tr>
    </table>
</body>
</html>