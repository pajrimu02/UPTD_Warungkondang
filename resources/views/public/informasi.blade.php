@extends('layouts.public')

@section('title', 'Informasi & Ketentuan Subsidi - UPTD Pelayanan Pertanian Warungkondang')

@section('content')

    <script>document.documentElement.classList.add('js')</script>
    <style>
        .js .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .7s ease; }
        .js .reveal.in { opacity: 1; transform: none; }
        [data-filter][aria-pressed="true"] { background: #1B4332; color: #fff; border-color: #1B4332; }
        [data-filter][aria-pressed="true"] .count { background: rgba(255,255,255,.2); color: #fff; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        @media (prefers-reduced-motion: reduce) {
            .js .reveal { opacity: 1; transform: none; transition: none; }
        }
    </style>

    @php
        $semua = collect($data ?? []);

        $kategoriList = $semua->map(fn ($i) => trim((string) $i->kategori))
            ->filter()->unique(fn ($k) => strtolower($k))->values();

        $hitung = fn ($k) => $semua->filter(fn ($i) => strtolower(trim((string) $i->kategori)) === strtolower($k))->count();

        $meta = fn ($k) => match (strtolower(trim((string) $k))) {
            'solar' => ['icon' => 'bi-fuel-pump', 'badge' => 'bg-amber-50 text-amber-700', 'ico' => 'bg-amber-50 text-amber-700'],
            'pupuk' => ['icon' => 'bi-flower1', 'badge' => 'bg-emerald-50 text-emerald-700', 'ico' => 'bg-emerald-50 text-emerald-700'],
            'poktan' => ['icon' => 'bi-people-fill', 'badge' => 'bg-sky-50 text-sky-700', 'ico' => 'bg-sky-50 text-sky-700'],
            'larangan', 'sanksi' => ['icon' => 'bi-exclamation-triangle', 'badge' => 'bg-red-50 text-red-700', 'ico' => 'bg-red-50 text-red-700'],
            default => ['icon' => 'bi-info-circle', 'badge' => 'bg-[#EAF2EC] text-[#2D6A4F]', 'ico' => 'bg-[#EAF2EC] text-[#1B4332]'],
        };

        // 1. Penggunaan BBM Bersubsidi yang Dibenarkan (Sesuai Poster Resmi UPTD)
        $penggunaanDibenarkan = [
            ['bi-truck-front', 'Traktor Pertanian', 'Untuk pengolahan lahan sawah dan kebun kelompok tani maupun usaha tani.'],
            ['bi-droplet-half', 'Pompa Air Pertanian', 'Untuk pengairan irigasi lahan pertanian dan budi daya tanaman pangan/hortikultura.'],
            ['bi-gear-wide-connected', 'Mesin Penggilingan Padi (RMU)', 'Untuk proses pascapanen perontokan dan penggilingan gabah menjadi beras.'],
            ['bi-tools', 'Alat/Mesin Pertanian Lainnya', 'Power thresher, cultivator, mesin pemotong rumput pakan, dan alsintan terdata lainnya.'],
        ];

        // 2. Contoh Penyalahgunaan BBM Bersubsidi (Sesuai Poster Resmi UPTD)
        $contohPenyalahgunaan = [
            ['bi-cash-coin', 'Dijual Kembali ke Pihak Lain', 'Memperjualbelikan BBM Solar bersubsidi yang ditebus menggunakan surat rekomendasi.'],
            ['bi-archive', 'Ditimbun untuk Kepentingan Pribadi', 'Menyimpan atau menimbun BBM bersubsidi melebihi kebutuhan operasional alsintan.'],
            ['bi-slash-circle', 'Digunakan di Luar Sektor Pertanian', 'Dipakai untuk kendaraan pribadi, angkutan umum, proyek konstruksi, atau industri non-tani.'],
            ['bi-file-earmark-x', 'Memalsukan Data atau Dokumen', 'Memanipulasi spesifikasi mesin, luas lahan, SKU, atau meminjamkan surat rekomendasi.'],
        ];

        // 3. Alur 6 Tahap Pengawasan & Proses Hukum Penyalahgunaan BBM (Sesuai Poster Resmi)
        $alurPengawasan = [
            ['1', 'bi-file-earmark-text', 'Mengajukan Surat Rekomendasi', 'Petani atau Kelompok Tani mengajukan surat rekomendasi ke UPTD sesuai kebutuhan alat/mesin pertanian.'],
            ['2', 'bi-fuel-pump', 'Membeli BBM Bersubsidi', 'Surat rekomendasi digunakan untuk membeli Solar bersubsidi secara resmi di SPBU penunjuk.'],
            ['3', 'bi-exclamation-diamond', 'Penyalahgunaan BBM', 'Digunakan bukan untuk kegiatan pertanian, dijual kembali, ditimbun, atau dialihkan ke pihak lain.'],
            ['4', 'bi-search', 'Pengawasan & Pemeriksaan', 'Dilakukan oleh UPTD Pertanian, Pertamina, Kepolisian, dan instansi terkait apabila ada dugaan pelanggaran.'],
            ['5', 'bi-bank', 'Proses Hukum', 'Jika terbukti menyalahgunakan BBM bersubsidi, diproses sesuai ketentuan hukum UU Migas yang berlaku.'],
            ['6', 'bi-shield-lock', 'Sanksi Hukum', 'Pidana penjara hingga 6 tahun dan denda paling tinggi Rp60 Miliar serta pencabutan rekomendasi.'],
        ];

        // 4. Ketentuan Layanan Lainnya di UPTD Warungkondang (Pupuk e-RDKK & Kelembagaan Poktan)
        $ketentuanLayananLain = [
            [
                'icon' => 'bi-flower1',
                'badge' => 'Pupuk Bersubsidi (Permentan 10/2022 jo. 01/2024)',
                'judul' => 'Ketentuan & Larangan Penyaluran Pupuk e-RDKK',
                'poin' => [
                    'Pupuk bersubsidi hanya diperuntukkan bagi petani yang tergabung dalam Kelompok Tani (Poktan) resmi dan terdaftar di SIMLUHTAN.',
                    'Alokasi didasarkan pada luas lahan garapan maksimal 2 hektare per musim tanam untuk komoditas wajib (padi, jagung, kedelai, cabai, bawang merah, bawang putih, tebu rakyat, kakao, kopi).',
                    'Dilarang keras memperjualbelikan pupuk bersubsidi di atas Harga Eceran Tertinggi (HET), menimbun, atau menyalurkan kepada pihak di luar daftar e-RDKK.',
                ],
            ],
            [
                'icon' => 'bi-people-fill',
                'badge' => 'Kelembagaan Tani (Permentan 67/2016)',
                'judul' => 'Ketentuan Pengukuhan & Keanggotaan Poktan',
                'poin' => [
                    'Satu petani (berdasarkan NIK 16 digit) hanya diperbolehkan terdaftar pada 1 Kelompok Tani aktif di wilayah desa hamparan lahannya.',
                    'Data luas lahan anggota wajib dibuktikan dengan dokumen SPPT atau bukti penguasaan lahan yang sah serta tidak melebihi Luas Baku Sawah (LBS) desa.',
                    'SK Pengukuhan Poktan diterbitkan resmi oleh Kepala UPTD Pelayanan Pertanian Warungkondang setelah seluruh syarat berkas terverifikasi.',
                ],
            ],
        ];
    @endphp

    {{-- ================= HERO ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen -mt-10">
        <div class="relative h-[300px] md:h-[360px] overflow-hidden bg-[#1B4332]">
            <img src="{{ asset('storage/home/uptd.png') }}" alt="Kantor UPTD Pelayanan Pertanian Warungkondang"
                 class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0F1F17]/95 via-[#0F1F17]/75 to-[#0F1F17]/35"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F1F17]/70 via-transparent to-transparent"></div>

            <div class="relative z-10 h-full max-w-6xl mx-auto px-6 flex flex-col justify-center">
                <nav class="flex items-center gap-2 text-xs text-white/70 mb-4" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                    <i class="bi bi-chevron-right text-[10px]"></i>
                    <span>Informasi Publik</span>
                    <i class="bi bi-chevron-right text-[10px]"></i>
                    <span class="text-white">Informasi & Ketentuan</span>
                </nav>
                <h1 class="font-serif text-4xl md:text-5xl text-white leading-tight">Informasi & Ketentuan</h1>
                <p class="mt-3 text-[#E9C85A] font-medium text-lg">Gunakan BBM & Pupuk Bersubsidi Sesuai Peruntukannya, Bukan untuk Disalahgunakan!</p>
                <p class="mt-2 text-white/80 text-sm max-w-xl">
                    Pedoman resmi penggunaan yang dibenarkan, contoh penyalahgunaan, alur pengawasan, dasar hukum, serta sanksi pidana di bidang pertanian.
                </p>
            </div>
        </div>
    </section>

    {{-- ================= PENGGUNAAN DIBENARKAN VS PENYALAHGUNAAN ================= --}}
    <section class="py-16 reveal">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-[#2D6A4F] font-semibold text-sm mb-2">PEDOMAN BBM BERSUBSIDI PERTANIAN</p>
            <h2 class="font-serif text-3xl text-[#1B4332] leading-snug">Peruntukan resmi dan contoh penyalahgunaan</h2>
            <p class="text-sm text-[#5C6B62] mt-2">Gunakan BBM bersubsidi dengan bijak untuk mendukung ketahanan pangan dan kesejahteraan petani.</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-6 items-stretch">

            {{-- KIRI: PENGGUNAAN YANG DIBENARKAN --}}
            <div class="bg-white border-2 border-[#2D6A4F]/30 rounded-3xl p-7 md:p-8 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 pb-5 border-b border-[#E1DCC9]">
                        <span class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-xl shrink-0">
                            <i class="bi bi-check-circle-fill"></i>
                        </span>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Sesuai Ketentuan</span>
                            <h3 class="font-serif text-2xl text-[#1B4332]">Penggunaan yang Dibenarkan</h3>
                        </div>
                    </div>

                    <ul class="mt-6 space-y-4">
                        @foreach ($penggunaanDibenarkan as [$icon, $judul, $isi])
                            <li class="flex gap-3.5 items-start bg-[#FAF9F5] border border-[#E1DCC9] rounded-2xl p-4">
                                <span class="w-10 h-10 shrink-0 rounded-xl bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-lg">
                                    <i class="bi {{ $icon }}"></i>
                                </span>
                                <div>
                                    <p class="font-semibold text-sm text-[#14231C]">{{ $judul }}</p>
                                    <p class="text-xs text-[#5C6B62] mt-1 leading-relaxed">{{ $isi }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-6 rounded-xl bg-[#EAF2EC] px-4 py-3 text-xs text-[#1B4332] font-medium flex items-center gap-2.5">
                    <i class="bi bi-patch-check-fill text-base shrink-0"></i>
                    <span>Wajib disertai Surat Rekomendasi UPTD aktif dan ditebus di SPBU penunjuk.</span>
                </div>
            </div>

            {{-- KANAN: CONTOH PENYALAHGUNAAN --}}
            <div class="bg-white border-2 border-red-200 rounded-3xl p-7 md:p-8 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 pb-5 border-b border-red-100">
                        <span class="w-11 h-11 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center text-xl shrink-0">
                            <i class="bi bi-x-circle-fill"></i>
                        </span>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-red-700">Dilarang Keras</span>
                            <h3 class="font-serif text-2xl text-red-900">Contoh Penyalahgunaan</h3>
                        </div>
                    </div>

                    <ul class="mt-6 space-y-4">
                        @foreach ($contohPenyalahgunaan as [$icon, $judul, $isi])
                            <li class="flex gap-3.5 items-start bg-red-50/50 border border-red-100 rounded-2xl p-4">
                                <span class="w-10 h-10 shrink-0 rounded-xl bg-red-100 text-red-700 flex items-center justify-center text-lg">
                                    <i class="bi {{ $icon }}"></i>
                                </span>
                                <div>
                                    <p class="font-semibold text-sm text-red-950">{{ $judul }}</p>
                                    <p class="text-xs text-red-900/80 mt-1 leading-relaxed">{{ $isi }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-900 font-medium flex items-center gap-2.5">
                    <i class="bi bi-exclamation-triangle-fill text-base text-red-700 shrink-0"></i>
                    <span>Penyalahgunaan BBM bersubsidi merugikan negara, petani lain, dan anak cucu kita.</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= DASAR HUKUM & SANKSI PIDANA ================= --}}
    <section class="pb-16 reveal">
        <div class="relative bg-[#1B4332] text-white rounded-3xl p-7 md:p-10 overflow-hidden shadow-xl shadow-[#1B4332]/20">
            <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#2D6A4F]/50"></div>
            <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-[#C9A227]/10"></div>

            <div class="relative grid lg:grid-cols-2 gap-6 items-stretch">
                {{-- Dasar Hukum --}}
                <div class="bg-white/10 border border-white/15 rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider bg-[#C9A227] text-[#1B4332] px-3 py-1 rounded-full">
                            <i class="bi bi-book-half"></i> Dasar Hukum
                        </span>
                        <h3 class="font-serif text-2xl mt-4 leading-snug">Ketentuan Perundang-Undangan Migas</h3>
                        <p class="text-sm text-[#E4EAE1] mt-3 leading-relaxed">
                            <strong>Undang-Undang Nomor 22 Tahun 2001</strong> tentang Minyak dan Gas Bumi sebagaimana telah diubah terakhir dengan
                            <strong>Undang-Undang Nomor 6 Tahun 2023</strong> tentang Penetapan Peraturan Pemerintah Pengganti Undang-Undang Nomor 2 Tahun 2022 tentang Cipta Kerja menjadi Undang-Undang, serta <strong>Peraturan BPH Migas Nomor 2 Tahun 2023</strong>.
                        </p>
                    </div>
                    <p class="text-xs text-[#CFE3D6] mt-5 pt-4 border-t border-white/15">
                        Pengawasan penyaluran dilakukan terpadu oleh UPTD Pertanian, Pertamina, Kepolisian, dan instansi terkait.
                    </p>
                </div>

                {{-- Sanksi Pidana --}}
                <div class="bg-red-950/70 border border-red-400/30 rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider bg-red-600 text-white px-3 py-1 rounded-full">
                            <i class="bi bi-exclamation-octagon-fill"></i> Sanksi Pidana (Pasal 55 UU Migas)
                        </span>
                        <h3 class="font-serif text-2xl mt-4 text-white leading-snug">Ancaman Hukuman Bagi Penyalahguna</h3>
                        <p class="text-sm text-red-100 mt-2">Setiap orang yang menyalahgunakan pengangkutan dan/atau niaga Bahan Bakar Minyak yang disubsidi Pemerintah dipidana dengan:</p>

                        <div class="grid sm:grid-cols-2 gap-3 mt-5">
                            <div class="bg-white/10 border border-white/15 rounded-xl p-4">
                                <p class="text-xs text-red-200 uppercase font-semibold">Pidana Penjara</p>
                                <p class="font-serif text-2xl font-bold text-[#E9C85A] mt-1">Paling Lama 6 Tahun</p>
                            </div>
                            <div class="bg-white/10 border border-white/15 rounded-xl p-4">
                                <p class="text-xs text-red-200 uppercase font-semibold">Denda Paling Tinggi</p>
                                <p class="font-serif text-2xl font-bold text-[#E9C85A] mt-1">Rp60 Miliar</p>
                                <p class="text-[11px] text-red-200 mt-0.5">(Rp60.000.000.000)</p>
                            </div>
                        </div>
                    </div>

                    <p class="text-xs text-red-200 mt-5 pt-4 border-t border-white/15">
                        Selain sanksi pidana, surat rekomendasi akan langsung dicabut dan pemohon diblokir dari pengajuan berikutnya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= ALUR 6 TAHAP PENGAWASAN & PENINDAKAN ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen bg-[#EEF3E7] py-16">
        <div class="max-w-6xl mx-auto px-6 reveal">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <p class="text-[#2D6A4F] font-semibold text-sm mb-2">ALUR PENGAWASAN & PENEGAKAN ATURAN</p>
                <h2 class="font-serif text-2xl md:text-3xl text-[#1B4332]">Alur penyalahgunaan BBM bersubsidi hingga sanksi hukum</h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($alurPengawasan as [$nomor, $icon, $judul, $isi])
                    @php $isBahaya = in_array($nomor, ['3', '5', '6'], true); @endphp
                    <div class="bg-white border {{ $isBahaya ? 'border-red-200' : 'border-[#E1DCC9]' }} rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-11 h-11 rounded-xl {{ $isBahaya ? 'bg-red-50 text-red-700' : 'bg-[#EAF2EC] text-[#1B4332]' }} flex items-center justify-center text-lg">
                                <i class="bi {{ $icon }}"></i>
                            </span>
                            <span class="w-7 h-7 rounded-full {{ $isBahaya ? 'bg-red-600 text-white' : 'bg-[#1B4332] text-white' }} text-xs font-bold flex items-center justify-center">
                                {{ $nomor }}
                            </span>
                        </div>
                        <h3 class="font-semibold {{ $isBahaya ? 'text-red-900' : 'text-[#14231C]' }}">{{ $judul }}</h3>
                        <p class="text-sm text-[#5C6B62] mt-2 leading-relaxed">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= INFORMASI LAYANAN LAINNYA (PUPUK & POKTAN) ================= --}}
    <section class="py-16 reveal">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-[#2D6A4F] font-semibold text-sm mb-2">KETENTUAN LAYANAN LAINNYA</p>
            <h2 class="font-serif text-2xl md:text-3xl text-[#1B4332]">Aturan Pupuk Bersubsidi & Kelembagaan Poktan</h2>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            @foreach ($ketentuanLayananLain as $kl)
                <div class="bg-white border border-[#E1DCC9] rounded-3xl p-7 shadow-sm">
                    <div class="flex items-center gap-3 pb-4 border-b border-[#E1DCC9]">
                        <span class="w-11 h-11 rounded-2xl bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-xl shrink-0">
                            <i class="bi {{ $kl['icon'] }}"></i>
                        </span>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#2D6A4F]">{{ $kl['badge'] }}</span>
                            <h3 class="font-serif text-xl text-[#1B4332]">{{ $kl['judul'] }}</h3>
                        </div>
                    </div>

                    <ul class="mt-5 space-y-3">
                        @foreach ($kl['poin'] as $p)
                            <li class="flex gap-3 items-start text-sm text-[#5C6B62] leading-relaxed">
                                <i class="bi bi-check2-circle text-[#2D6A4F] text-base mt-0.5 shrink-0"></i>
                                <span>{{ $p }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= PENGUMUMAN DINAMIS DARI ADMIN (JIKA ADA) ================= --}}
    @if ($semua->isNotEmpty())
        <section class="relative left-1/2 -translate-x-1/2 w-screen bg-[#EEF3E7] py-16">
            <div class="max-w-4xl mx-auto px-6 reveal">
                <div class="flex items-end justify-between flex-wrap gap-4 mb-7">
                    <div>
                        <p class="text-[#2D6A4F] font-semibold text-sm mb-1">PENGUMUMAN & KETENTUAN</p>
                        <h2 class="font-serif text-2xl md:text-3xl text-[#1B4332]">Informasi terbaru dari UPTD</h2>
                    </div>

                    @if ($kategoriList->isNotEmpty())
                        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori">
                            <button type="button" data-filter="semua" aria-pressed="true"
                                    class="inline-flex items-center gap-2 text-sm font-medium bg-white text-[#5C6B62] border border-[#E1DCC9] rounded-full px-4 py-2 transition hover:border-[#2D6A4F]">
                                Semua <span class="count text-xs rounded-full bg-[#F5F3EC] text-[#5C6B62] px-2 py-0.5">{{ $semua->count() }}</span>
                            </button>
                            @foreach ($kategoriList as $k)
                                <button type="button" data-filter="{{ strtolower($k) }}" aria-pressed="false"
                                        class="inline-flex items-center gap-2 text-sm font-medium bg-white text-[#5C6B62] border border-[#E1DCC9] rounded-full px-4 py-2 transition hover:border-[#2D6A4F]">
                                    {{ ucfirst($k) }} <span class="count text-xs rounded-full bg-[#F5F3EC] text-[#5C6B62] px-2 py-0.5">{{ $hitung($k) }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="space-y-3">
                    @foreach ($semua as $item)
                        @php $m = $meta($item->kategori); @endphp
                        <details data-item data-kategori="{{ strtolower(trim((string) $item->kategori)) }}"
                                 class="group bg-white border border-[#E1DCC9] rounded-2xl overflow-hidden transition open:shadow-lg open:border-[#2D6A4F]">
                            <summary class="flex items-center gap-4 p-5 cursor-pointer select-none">
                                <span class="w-11 h-11 shrink-0 rounded-xl {{ $m['ico'] }} flex items-center justify-center text-lg">
                                    <i class="bi {{ $m['icon'] }}"></i>
                                </span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($item->kategori)
                                            <span class="text-[11px] font-semibold uppercase tracking-wide rounded-full px-2.5 py-0.5 {{ $m['badge'] }}">{{ $item->kategori }}</span>
                                        @endif
                                        @if ($item->created_at)
                                            <span class="text-xs text-[#8C9086]">{{ $item->created_at->translatedFormat('d F Y') }}</span>
                                        @endif
                                    </div>
                                    <h3 class="font-semibold text-[#14231C] mt-1 leading-snug">{{ $item->judul }}</h3>
                                </div>
                                <i class="bi bi-chevron-down text-[#5C6B62] transition-transform duration-300 group-open:rotate-180"></i>
                            </summary>

                            <div class="px-5 pb-5 pl-[4.75rem]">
                                <div class="text-sm text-[#5C6B62] leading-relaxed border-t border-[#E1DCC9] pt-4">
                                    {!! nl2br(e($item->isi)) !!}
                                </div>
                            </div>
                        </details>
                    @endforeach
                </div>

                <div id="kosong" class="hidden bg-white border border-[#E1DCC9] rounded-3xl px-6 py-12 text-center mt-3">
                    <p class="text-sm text-[#5C6B62]">Belum ada informasi untuk kategori ini.</p>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= LAPOR & FAQ ================= --}}
    <section class="pb-16 reveal">
        <div class="grid md:grid-cols-2 gap-5">
            <div class="bg-amber-50 border border-amber-200 rounded-3xl p-7">
                <span class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl">
                    <i class="bi bi-megaphone"></i>
                </span>
                <h3 class="font-serif text-xl text-amber-900 mt-4">Menemukan penyalahgunaan?</h3>
                <p class="text-sm text-amber-900/80 mt-2 leading-relaxed">
                    Bantu kami menjaga agar BBM dan pupuk bersubsidi tepat sasaran. Sampaikan laporan atau informasi kepada petugas UPTD.
                </p>
                <a href="{{ route('hubungi') }}" class="inline-flex items-center gap-2 mt-4 text-sm font-semibold text-amber-900 underline underline-offset-2">
                    Hubungi petugas <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="bg-white border border-[#E1DCC9] rounded-3xl p-7">
                <span class="w-12 h-12 rounded-xl bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-xl">
                    <i class="bi bi-question-circle"></i>
                </span>
                <h3 class="font-serif text-xl text-[#1B4332] mt-4">Masih ada pertanyaan seputar aturan?</h3>
                <p class="text-sm text-[#5C6B62] mt-2 leading-relaxed">
                    Lihat jawaban pertanyaan yang paling sering diajukan seputar Poktan, e-RDKK pupuk, dan surat rekomendasi solar.
                </p>
                <a href="{{ route('faq') }}" class="inline-flex items-center gap-2 mt-4 text-sm font-semibold text-[#1B4332] underline underline-offset-2">
                    Buka FAQ <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- ================= PENUTUP ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen bg-[#1B4332] text-white overflow-hidden">
        <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-[#2D6A4F]/40"></div>
        <div class="absolute -bottom-32 -left-20 w-96 h-96 rounded-full bg-[#C9A227]/10"></div>

        <div class="relative max-w-6xl mx-auto px-6 py-16 text-center reveal">
            <h2 class="font-serif text-3xl md:text-4xl leading-tight">Sudah paham seluruh ketentuannya?</h2>
            <p class="text-[#CFE3D6] mt-3 max-w-md mx-auto">Ajukan layanan Poktan, BBM Solar, atau e-RDKK Pupuk secara online sesuai ketentuan.</p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('infopublik.pelayanan') }}" class="inline-flex items-center gap-2 bg-[#C9A227] hover:bg-[#D8B23A] text-[#1B4332] font-semibold px-7 py-3 rounded-full transition">
                    Lihat Pelayanan <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('infopublik.stokkuota') }}" class="inline-flex items-center gap-2 border border-white/60 hover:bg-white/10 text-white font-semibold px-7 py-3 rounded-full transition">
                    Info Kuota & Penyalur
                </a>
            </div>
        </div>
    </section>

    <script>
        (function () {
            const els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('in')); }
            else {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
                }, { threshold: 0.12 });
                els.forEach(e => io.observe(e));
            }

            const tabs = document.querySelectorAll('[data-filter]');
            const items = document.querySelectorAll('[data-item]');
            const kosong = document.getElementById('kosong');

            tabs.forEach(tab => tab.addEventListener('click', () => {
                const f = tab.dataset.filter;
                tabs.forEach(t => t.setAttribute('aria-pressed', t === tab ? 'true' : 'false'));

                let tampil = 0;
                items.forEach(it => {
                    const cocok = f === 'semua' || it.dataset.kategori === f;
                    it.classList.toggle('hidden', !cocok);
                    if (cocok) tampil++;
                });
                if (kosong) kosong.classList.toggle('hidden', tampil > 0);
            }));
        })();
    </script>

@endsection