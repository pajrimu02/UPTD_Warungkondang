<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 1.2cm 1.6cm; }
        body { font-family: "Times New Roman", serif; font-size: 10.5px; line-height: 1.32; color: #000; margin: 0; }
        .draf { text-align: center; font-size: 9.5px; color: #B00020; border: 1px solid #B00020; padding: 2px; margin-bottom: 6px; }
        .kop { border-bottom: 2.5px double #000; padding-bottom: 4px; margin-bottom: 8px; text-align: center; }
        .kop p { margin: 0; text-align: center; line-height: 1.2; }
        .judul { text-align: center; font-weight: bold; margin: 0; line-height: 1.25; }
        .judul-besar { font-size: 12px; }
        .nomor { text-align: center; margin: 1px 0 6px; }
        p { margin: 0 0 3px; text-align: justify; }
        table.kv { width: 100%; border-collapse: collapse; margin: 2px 0; }
        table.kv td { vertical-align: top; padding: 1px 4px 1px 0; }
        table.kv td.l { width: 130px; }
        table.isi { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        table.isi td { vertical-align: top; padding: 1.5px 0; }
        table.isi td.l { width: 82px; font-weight: bold; }
        table.isi td.n { width: 14px; }
        table.tabel { width: 100%; border-collapse: collapse; margin: 4px 0 6px; }
        table.tabel thead { display: table-header-group; }
        table.tabel tr { page-break-inside: avoid; }
        table.tabel th, table.tabel td { border: 1px solid #000; padding: 2.5px 5px; font-size: 9.5px; line-height: 1.2; }
        table.tabel th { text-align: center; background-color: #f4f4f4; }
        table.ttd { width: 100%; margin-top: 10px; page-break-inside: avoid; }
        table.ttd td.kanan { width: 245px; text-align: center; vertical-align: top; line-height: 1.25; }
        .lampiran-break { page-break-before: always; }
        .lampiran-meta { width: 260px; margin-left: auto; font-size: 9.5px; line-height: 1.25; margin-bottom: 8px; }
        .lampiran-meta td { vertical-align: top; padding: 0.5px 2px; }
    </style>
</head>
<body>
@php
    $p = $poktan;
    $urut = ['ketua' => 1, 'sekretaris' => 2, 'bendahara' => 3, 'anggota' => 4];
    $aktif = $p->anggota->where('status', '!=', 'nonaktif')
        ->sortBy(fn ($a) => ($urut[$a->jabatan] ?? 9) . '|' . $a->nama)->values();
    $pengurus = $aktif->whereIn('jabatan', ['ketua', 'sekretaris', 'bendahara'])->values();
    $anggotaBiasa = $aktif->where('jabatan', 'anggota')->count();
    $jumlah = $aktif->count();
    $luas = $aktif->sum('luas_lahan_ha');
    $fmt = fn ($n) => number_format((float) $n, 2, ',', '.');

    $nomor = $p->getAttribute('nomor_sk') ?: '500.6.1/___/UPTD-WRK/___/____';
    $tanggal = $p->getAttribute('tanggal_sk') ?: ($p->disetujui_at ?: now());
    $tglIndo = \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y');
    $namaPoktan = strtoupper($p->nama_kelompok);
    $desa = $p->desa?->nama ?? '-';
    $kodeDesa = $p->desa?->kode_desa ?? '-';
    $kec = config('uptd.kecamatan');
    $kab = config('uptd.kabupaten');
    $ketua = $aktif->firstWhere('jabatan', 'ketua');
@endphp

    @if ($draf ?? false)
        <div class="draf">PRATINJAU DOKUMEN (DRAF) — Belum Disahkan / Belum Ditandatangani Kepala UPTD.</div>
    @endif

    {{-- ================= HALAMAN 1: SURAT KEPUTUSAN UTAMA ================= --}}
    <div class="kop">
        <p style="font-size: 12px; font-weight: bold;">PEMERINTAH KABUPATEN {{ strtoupper($kab) }}</p>
        <p style="font-size: 11.5px; font-weight: bold;">DINAS TANAMAN PANGAN, HORTIKULTURA, PERKEBUNAN DAN KETAHANAN PANGAN</p>
        <p style="font-size: 12px; font-weight: bold;">{{ strtoupper(config('uptd.nama')) }}</p>
        <p style="font-size: 9.5px;">Kecamatan {{ $kec }}, Kabupaten {{ $kab }}, Provinsi Jawa Barat</p>
    </div>

    <p class="judul judul-besar">KEPUTUSAN KEPALA {{ strtoupper(config('uptd.nama')) }}</p>
    <p class="nomor">NOMOR : {{ $nomor }}</p>
    <p class="judul">TENTANG PENGUKUHAN KELOMPOK TANI "{{ $namaPoktan }}"</p>
    <p class="judul">DESA {{ strtoupper($desa) }} KECAMATAN {{ strtoupper($kec) }} KABUPATEN {{ strtoupper($kab) }}</p>
    <p class="judul" style="margin: 6px 0;">KEPALA {{ strtoupper(config('uptd.nama')) }},</p>

    <table class="isi">
        <tr>
            <td class="l">Menimbang</td><td class="n">:</td>
            <td>
                <table width="100%" style="border-collapse: collapse;">
                    <tr><td width="16" valign="top">a.</td><td><p>bahwa untuk meningkatkan kemandirian serta efektivitas pembinaan dan fasilitasi sarana produksi pertanian, perlu dibentuk kelembagaan kelompok tani yang dikukuhkan secara resmi;</p></td></tr>
                    <tr><td valign="top">b.</td><td><p>bahwa Kelompok Tani "{{ $p->nama_kelompok }}" di Desa {{ $desa }}, Kec. {{ $kec }} telah memenuhi persyaratan administrasi dan teknis dengan jumlah anggota {{ $jumlah }} orang serta total luas lahan garapan {{ $fmt($luas) }} ha, sehingga perlu ditetapkan dengan Keputusan Kepala {{ config('uptd.nama') }};</p></td></tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="l">Mengingat</td><td class="n">:</td>
            <td>
                <table width="100%" style="border-collapse: collapse;">
                    <tr><td width="16" valign="top">1.</td><td><p>Undang-Undang Nomor 19 Tahun 2013 tentang Perlindungan dan Pemberdayaan Petani;</p></td></tr>
                    <tr><td valign="top">2.</td><td><p>Peraturan Menteri Pertanian Nomor 67/Permentan/SM.050/12/2016 tentang Pembinaan Kelembagaan Petani;</p></td></tr>
                    <tr><td valign="top">3.</td><td><p>Peraturan Menteri Pertanian Nomor 03/Permentan/SM.200/1/2018 tentang Pedoman Penyelenggaraan Penyuluhan Pertanian;</p></td></tr>
                    <tr><td valign="top">4.</td><td><p>Peraturan Bupati {{ $kab }} tentang Susunan Organisasi, Tugas, dan Tata Kerja UPTD pada Dinas Pertanian Kabupaten {{ $kab }};</p></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <p class="judul" style="margin: 5px 0;">MEMUTUSKAN :</p>

    <table class="isi">
        <tr>
            <td class="l">Menetapkan</td><td class="n">:</td>
            <td><p><b>KEPUTUSAN KEPALA {{ strtoupper(config('uptd.nama')) }} TENTANG PENGUKUHAN KELOMPOK TANI "{{ $namaPoktan }}".</b></p></td>
        </tr>
        <tr>
            <td class="l">KESATU</td><td class="n">:</td>
            <td>
                <p>Mengukuhkan Kelompok Tani "{{ $p->nama_kelompok }}" sebagai kelembagaan petani resmi dengan identitas:</p>
                <table class="kv">
                    <tr>
                        <td class="l">Nama / ID Poktan</td>
                        <td>: <b>{{ $p->nama_kelompok }}</b> (No. Reg: {{ str_pad((string) $p->id_poktans, 4, '0', STR_PAD_LEFT) }})</td>
                    </tr>
                    <tr>
                        <td class="l">Ketua Kelompok</td>
                        <td>: {{ $ketua?->nama ?? $p->nama_ketua ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="l">Sekretariat & Desa</td>
                        <td>: {{ $p->alamat ?: '-' }}, Desa {{ $desa }} ({{ $kodeDesa }}), Kec. {{ $kec }}</td>
                    </tr>
                    <tr>
                        <td class="l">Anggota / Luas Lahan</td>
                        <td>: {{ $jumlah }} orang / {{ $fmt($luas) }} hektare (Kelas Kemampuan: <b>Kelas Pemula</b>)</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="l">KEDUA</td><td class="n">:</td>
            <td>
                <p>Menetapkan susunan pengurus inti Kelompok Tani "{{ $p->nama_kelompok }}" sebagai berikut:</p>
                <table class="kv" style="margin: 2px 0 3px;">
                    @forelse ($pengurus as $pg)
                        <tr>
                            <td class="l">{{ ucfirst($pg->jabatan) }}</td>
                            <td>: <b>{{ $pg->nama }}</b> {{ $pg->nik ? '(NIK: ' . $pg->nik . ')' : '' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="l">Ketua</td>
                            <td>: <b>{{ $p->nama_ketua ?? '-' }}</b></td>
                        </tr>
                    @endforelse
                    <tr>
                        <td class="l">Total Keseluruhan</td>
                        <td>: <b>{{ $jumlah }} orang</b>@if ($anggotaBiasa > 0) (terdiri atas {{ $pengurus->count() }} pengurus dan {{ $anggotaBiasa }} anggota)@endif</td>
                    </tr>
                </table>
                <p>Adapun daftar lengkap seluruh anggota beserta luas lahan garapan tercantum pada <b>Lampiran</b> yang merupakan bagian tidak terpisahkan dari Keputusan ini.</p>
            </td>
        </tr>
        <tr>
            <td class="l">KETIGA</td><td class="n">:</td>
            <td><p>Kelompok Tani berhak memperoleh pembinaan penyuluhan serta fasilitasi akses sarana produksi bersubsidi (pupuk dan BBM jenis tertentu), dan berkewajiban menyusun rencana kebutuhan kelompok serta melaporkan setiap perubahan data anggota kepada {{ config('uptd.nama') }}.</p></td>
        </tr>
        <tr>
            <td class="l">KEEMPAT</td><td class="n">:</td>
            <td><p>Keputusan ini mulai berlaku pada tanggal ditetapkan, dengan ketentuan apabila di kemudian hari terdapat kekeliruan akan diadakan perbaikan sebagaimana mestinya.</p></td>
        </tr>
    </table>

    <table class="ttd">
        <tr>
            <td></td>
            <td class="kanan">
                <p style="text-align:left; margin-bottom:4px;">Ditetapkan di : {{ config('uptd.tempat') }}<br>Pada tanggal : {{ $tglIndo }}</p>
                <p style="text-align:center; margin:0;"><b>{{ strtoupper(config('uptd.sk_jabatan_penandatangan')) }},</b></p>
                <br><br><br>
                <p style="text-align:center; margin:0;"><b><u>{{ config('uptd.sk_nama_penandatangan') }}</u></b><br>{{ config('uptd.sk_nip_penandatangan') }}</p>
            </td>
        </tr>
    </table>

    {{-- ================= HALAMAN 2: LAMPIRAN DAFTAR ANGGOTA ================= --}}
    <div class="lampiran-break">
        @if ($draf ?? false)
            <div class="draf">PRATINJAU LAMPIRAN (DRAF) — Belum Disahkan / Belum Ditandatangani Kepala UPTD.</div>
        @endif

        <table class="lampiran-meta">
            <tr><td width="65">Lampiran</td><td width="8">:</td><td>Keputusan Kepala {{ config('uptd.nama') }}</td></tr>
            <tr><td>Nomor</td><td>:</td><td>{{ $nomor }}</td></tr>
            <tr><td>Tanggal</td><td>:</td><td>{{ $tglIndo }}</td></tr>
            <tr><td>Tentang</td><td>:</td><td>Pengukuhan Kelompok Tani "{{ $p->nama_kelompok }}"</td></tr>
        </table>

        <p class="judul" style="font-size: 11px; margin-bottom: 6px;">
            SUSUNAN PENGURUS DAN DAFTAR ANGGOTA KELOMPOK TANI "{{ $namaPoktan }}"<br>
            DESA {{ strtoupper($desa) }} KECAMATAN {{ strtoupper($kec) }} KABUPATEN {{ strtoupper($kab) }}
        </p>

        <table class="tabel">
            <thead>
                <tr>
                    <th width="22">No</th>
                    <th>Nama Lengkap</th>
                    <th width="102">NIK</th>
                    <th width="105">Tempat, Tgl Lahir</th>
                    <th>Alamat</th>
                    <th width="62">Jabatan</th>
                    <th width="55">Luas (ha)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($aktif as $i => $a)
                    <tr>
                        <td align="center">{{ $i + 1 }}</td>
                        <td>{{ $a->nama }}</td>
                        <td align="center">{{ $a->nik ?: '-' }}</td>
                        <td>{{ $a->tempat_lahir ? $a->tempat_lahir . ', ' . $a->tanggal_lahir?->format('d-m-Y') : '-' }}</td>
                        <td>{{ $a->alamat ?: '-' }}</td>
                        <td align="center">{{ ucfirst($a->jabatan) }}</td>
                        <td align="right">{{ $fmt($a->luas_lahan_ha) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="6" align="right"><b>Total Keseluruhan ({{ $jumlah }} Anggota)</b></td>
                    <td align="right"><b>{{ $fmt($luas) }}</b></td>
                </tr>
            </tbody>
        </table>

        <table class="ttd">
            <tr>
                <td></td>
                <td class="kanan">
                    <p style="text-align:center; margin:0;"><b>{{ strtoupper(config('uptd.sk_jabatan_penandatangan')) }},</b></p>
                    <br><br><br>
                    <p style="text-align:center; margin:0;"><b><u>{{ config('uptd.sk_nama_penandatangan') }}</u></b><br>{{ config('uptd.sk_nip_penandatangan') }}</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
