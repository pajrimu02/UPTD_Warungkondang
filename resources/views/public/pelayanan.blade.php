@extends('layouts.public')

@section('title', 'Pelayanan - UPTD Pelayanan Pertanian Warungkondang')

@section('content')

    <script>document.documentElement.classList.add('js')</script>
    <style>
        .js .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .7s ease; }
        .js .reveal.in { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .js .reveal { opacity: 1; transform: none; transition: none; }
        }
    </style>

    @php
        // CTA menyesuaikan status login & peran
        if (! auth()->check()) {
            $urlPoktan = route('login');
            $labelPoktan = 'Masuk untuk Mengajukan';

            $urlSolar = route('login');
            $labelSolar = 'Masuk untuk Mengajukan';

            $urlPupuk = route('login');
            $labelPupuk = 'Masuk untuk Mengajukan';
        } elseif (auth()->user()->role === 'admin') {
            $urlPoktan = route('admin.poktan.index');
            $labelPoktan = 'Kelola Poktan';

            $urlSolar = route('admin.surat-solar.index');
            $labelSolar = 'Kelola Surat Solar';

            $urlPupuk = route('admin.surat-pupuk.index');
            $labelPupuk = 'Kelola Surat Pupuk';
        } elseif (in_array(auth()->user()->role, ['ketua', 'kepala'], true)) {
            $urlPoktan = route('ketua.surat.index');
            $labelPoktan = 'Buka Panel TTD';

            $urlSolar = route('ketua.surat.index');
            $labelSolar = 'Buka Panel TTD';

            $urlPupuk = route('ketua.surat.index');
            $labelPupuk = 'Buka Panel TTD';
        } else {
            $urlPoktan = route('user.poktan');
            $labelPoktan = 'Kelola / Ajukan Poktan';

            $urlSolar = route('user.surat-solar.create');
            $labelSolar = 'Ajukan Rekomendasi';

            $urlPupuk = route('user.surat-pupuk.create');
            $labelPupuk = 'Ajukan e-RDKK Pupuk';
        }

        // 1. Persyaratan Kelembagaan Poktan (Permentan 67/2016 & SIMLUHTAN)
        $syaratPoktan = [
            ['bi-people-fill', 'Susunan Pengurus & Anggota', 'Minimal 1 ketua serta anggota aktif dalam satu hamparan desa di Kecamatan Warungkondang.'],
            ['bi-person-vcard', 'Identitas Kependudukan', 'Unggah KTP & Kartu Keluarga (KK) 16 digit untuk setiap pengurus dan anggota.'],
            ['bi-map', 'Bukti Garapan Lahan (SPPT)', 'Lampirkan SPPT/bukti garapan sah sesuai batas Luas Baku Sawah (LBS) desa setempat.'],
        ];

        // 2. Persyaratan BBM Solar Bersubsidi (PerBPH Migas No. 2/2023 & XStar)
        $syaratSolar = [
            ['bi-person-vcard', 'KTP Pemohon (16 Digit)', 'Dapat diajukan secara perorangan (mandiri) maupun anggota Poktan aktif.'],
            ['bi-file-earmark-text', 'Surat Keterangan Usaha (SKU)', 'Keterangan usaha tani/alsintan dari desa atau kelompok tani.'],
            ['bi-camera', 'Foto Alat/Mesin Pertanian', 'Traktor, pompa air, RMU, power thresher, atau alsintan sejenis beserta spesifikasi daya & jam operasi.'],
        ];

        // 3. Persyaratan Pupuk Bersubsidi (Permentan 10/2022 jo. 01/2024 & e-RDKK)
        $syaratPupuk = [
            ['bi-diagram-3', 'Wajib Tergabung di Poktan Aktif', 'Pengajuan dilakukan kolektif oleh Ketua/Pengurus Poktan yang telah memiliki SK Pengukuhan UPTD.'],
            ['bi-person-lines-fill', 'Data Induk e-RDKK Anggota', 'NIK, tempat/tanggal lahir, dan nama ibu kandung anggota terverifikasi untuk validasi SIMLUHTAN.'],
            ['bi-calendar3', 'Rencana 3 Masa Tanam (MT)', 'Rincian luas lahan, komoditas wajib, dan kebutuhan Urea, NPK, NPK Formula, Organik, atau ZA.'],
        ];

        // Layanan pendukung lainnya (tanpa ketergantungan Stok & Kuota / Galeri)
        $layananDb = collect($daftarLayanan ?? [])
            ->reject(fn ($l) => str_contains(strtolower($l->nama_layanan), 'solar')
                             || str_contains(strtolower($l->nama_layanan), 'pupuk')
                             || str_contains(strtolower($l->nama_layanan), 'poktan')
                             || str_contains(strtolower($l->nama_layanan), 'kuota'))
            ->map(fn ($l) => [
                'icon' => str_starts_with((string) $l->icon, 'bi-') ? $l->icon : 'bi-file-earmark-text',
                'judul' => $l->nama_layanan,
                'isi' => $l->deskripsi,
                'url' => null,
                'label' => null,
            ])->values();

        $layananBawaan = collect([
            ['icon' => 'bi-shield-exclamation', 'judul' => 'Aturan & Larangan Subsidi',
             'isi' => 'Ketentuan penggunaan BBM dan pupuk bersubsidi sesuai Permentan & BPH Migas beserta sanksi penyalahgunaan.',
             'url' => route('infopublik.informasi'), 'label' => 'Baca ketentuan'],
            ['icon' => 'bi-people', 'judul' => 'Pendampingan Penyuluh (PPL)',
             'isi' => 'Pendampingan teknis dan verifikasi lapangan oleh PPL wilayah binaan 11 desa di Kecamatan Warungkondang.',
             'url' => route('hubungi'), 'label' => 'Hubungi kami'],
            ['icon' => 'bi-book', 'judul' => 'Edukasi Pertanian',
             'isi' => 'Artikel dan materi edukasi seputar budi daya, pemupukan berimbang, dan perawatan alat mesin pertanian.',
             'url' => route('infopublik.edukasi'), 'label' => 'Baca edukasi'],
            ['icon' => 'bi-megaphone', 'judul' => 'Kritik & Saran',
             'isi' => 'Sampaikan masukan untuk peningkatan mutu pelayanan UPTD melalui akun petani yang terdaftar.',
             'url' => auth()->check() && auth()->user()->role === 'user' ? route('user.kritiksaran.create') : route('kritiksaran.publik'),
             'label' => 'Sampaikan masukan'],
            ['icon' => 'bi-question-circle', 'judul' => 'Pertanyaan Umum (FAQ)',
             'isi' => 'Jawaban atas pertanyaan yang sering diajukan seputar pengukuhan Poktan, e-RDKK pupuk, dan rekomendasi solar.',
             'url' => route('faq'), 'label' => 'Buka FAQ'],
            ['icon' => 'bi-qr-code-scan', 'judul' => 'Gabung Poktan via Kode Undangan',
             'isi' => 'Petani yang telah menerima kode undangan dari Ketua Poktan dapat langsung mendaftarkan keanggotaannya.',
             'url' => auth()->check() && auth()->user()->role === 'user' ? route('user.poktan.gabung') : route('login'),
             'label' => 'Gabung kelompok tani'],
        ]);

        $layananList = $layananDb->isNotEmpty() ? $layananDb : $layananBawaan;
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
                    <span class="text-white">Pelayanan</span>
                </nav>
                <h1 class="font-serif text-4xl md:text-5xl text-white leading-tight">Pelayanan UPTD</h1>
                <p class="mt-3 text-[#E9C85A] font-medium text-lg">Cepat, tepat, transparan, dan tanpa pungutan</p>
                <p class="mt-2 text-white/80 text-sm max-w-xl">
                    Layanan pengukuhan kelembagaan Kelompok Tani (Poktan), surat rekomendasi BBM Solar bersubsidi, serta pengajuan e-RDKK Pupuk bersubsidi di Kecamatan Warungkondang.
                </p>
            </div>
        </div>
    </section>

    {{-- ================= 3 LAYANAN UTAMA ================= --}}
    <section class="py-16 reveal">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-[#2D6A4F] font-semibold text-sm mb-2">LAYANAN UTAMA</p>
            <h2 class="font-serif text-3xl text-[#1B4332] leading-snug">Tiga layanan terpadu untuk petani Warungkondang</h2>
            <p class="text-sm text-[#5C6B62] mt-2">Seluruh pengajuan diproses secara digital hingga penerbitan dokumen resmi bertanda tangan.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">

            {{-- ===== 1. KELEMBAGAAN POKTAN ===== --}}
            <div class="flex flex-col bg-white border border-[#E1DCC9] rounded-3xl overflow-hidden shadow-sm">
                <div class="relative bg-[#143326] text-white p-7 overflow-hidden">
                    <div class="absolute -top-14 -right-14 w-44 h-44 rounded-full bg-[#2D6A4F]/50"></div>
                    <div class="absolute -bottom-16 -left-10 w-48 h-48 rounded-full bg-[#C9A227]/10"></div>

                    <div class="relative">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/20 text-xs font-medium px-3 py-1">
                            <i class="bi bi-diagram-3 text-[#E9C85A]"></i> Standar SIMLUHTAN
                        </span>

                        <div class="flex items-center gap-3.5 mt-4">
                            <span class="w-12 h-12 shrink-0 rounded-2xl bg-[#C9A227] text-[#1B4332] flex items-center justify-center text-xl">
                                <i class="bi bi-people-fill"></i>
                            </span>
                            <h3 class="font-serif text-xl leading-snug">Pengukuhan Kelompok Tani (Poktan)</h3>
                        </div>

                        <p class="text-[#CFE3D6] mt-4 leading-relaxed text-sm">
                            Pendaftaran kelembagaan tani baru, undangan anggota berbasis kode unik, verifikasi berkas lahan, hingga penerbitan SK Pengukuhan Kepala UPTD.
                        </p>

                        <div class="mt-5 flex flex-wrap gap-2.5">
                            <a href="{{ $urlPoktan }}" class="inline-flex items-center gap-2 bg-[#C9A227] hover:bg-[#D8B23A] text-[#1B4332] text-sm font-semibold px-5 py-2.5 rounded-full transition">
                                {{ $labelPoktan }} <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-[#2D6A4F] font-semibold text-xs tracking-wide">PERSYARATAN KELEMBAGAAN</p>
                        <ul class="mt-4 space-y-3.5">
                            @foreach ($syaratPoktan as [$icon, $judul, $isi])
                                <li class="flex gap-3 items-start">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-sm">
                                        <i class="bi {{ $icon }}"></i>
                                    </span>
                                    <div>
                                        <p class="font-semibold text-sm text-[#14231C]">{{ $judul }}</p>
                                        <p class="text-xs text-[#5C6B62] mt-0.5 leading-relaxed">{{ $isi }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <p class="mt-5 text-xs text-[#5C6B62] bg-[#F5F3EC] rounded-xl px-3.5 py-2.5 leading-relaxed">
                        <i class="bi bi-patch-check text-[#2D6A4F]"></i>
                        Menjadi syarat dasar untuk pengajuan pupuk bersubsidi kolektif.
                    </p>
                </div>
            </div>

            {{-- ===== 2. BBM SOLAR BERSUBSIDI ===== --}}
            <div class="flex flex-col bg-white border border-[#E1DCC9] rounded-3xl overflow-hidden shadow-sm">
                <div class="relative bg-[#1B4332] text-white p-7 overflow-hidden">
                    <div class="absolute -top-14 -right-14 w-44 h-44 rounded-full bg-[#2D6A4F]/50"></div>
                    <div class="absolute -bottom-16 -left-10 w-48 h-48 rounded-full bg-[#C9A227]/10"></div>

                    <div class="relative">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/20 text-xs font-medium px-3 py-1">
                            <i class="bi bi-person-check text-[#E9C85A]"></i> Mandiri atau Poktan
                        </span>

                        <div class="flex items-center gap-3.5 mt-4">
                            <span class="w-12 h-12 shrink-0 rounded-2xl bg-[#C9A227] text-[#1B4332] flex items-center justify-center text-xl">
                                <i class="bi bi-fuel-pump"></i>
                            </span>
                            <h3 class="font-serif text-xl leading-snug">Rekomendasi BBM Solar Bersubsidi</h3>
                        </div>

                        <p class="text-[#CFE3D6] mt-4 leading-relaxed text-sm">
                            Surat rekomendasi pembelian solar bersubsidi (JBT) untuk traktor, pompa air, penggilingan padi (RMU), dan alsintan sesuai ketentuan BPH Migas.
                        </p>

                        <div class="mt-5 flex flex-wrap gap-2.5">
                            <a href="{{ $urlSolar }}" class="inline-flex items-center gap-2 bg-[#C9A227] hover:bg-[#D8B23A] text-[#1B4332] text-sm font-semibold px-5 py-2.5 rounded-full transition">
                                {{ $labelSolar }} <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-[#2D6A4F] font-semibold text-xs tracking-wide">PERSYARATAN BERKAS</p>
                        <ul class="mt-4 space-y-3.5">
                            @foreach ($syaratSolar as [$icon, $judul, $isi])
                                <li class="flex gap-3 items-start">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-sm">
                                        <i class="bi {{ $icon }}"></i>
                                    </span>
                                    <div>
                                        <p class="font-semibold text-sm text-[#14231C]">{{ $judul }}</p>
                                        <p class="text-xs text-[#5C6B62] mt-0.5 leading-relaxed">{{ $isi }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <p class="mt-5 text-xs text-[#5C6B62] bg-[#F5F3EC] rounded-xl px-3.5 py-2.5 leading-relaxed">
                        <i class="bi bi-info-circle text-[#2D6A4F]"></i>
                        Format JPG, PNG, atau PDF maks. 2 MB. Tidak wajib tergabung Poktan.
                    </p>
                </div>
            </div>

            {{-- ===== 3. PUPUK BERSUBSIDI ===== --}}
            <div class="flex flex-col bg-white border border-[#E1DCC9] rounded-3xl overflow-hidden shadow-sm">
                <div class="relative bg-[#2D6A4F] text-white p-7 overflow-hidden">
                    <div class="absolute -top-14 -right-14 w-44 h-44 rounded-full bg-[#7FA650]/40"></div>
                    <div class="absolute -bottom-16 -left-10 w-48 h-48 rounded-full bg-[#C9A227]/15"></div>

                    <div class="relative">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/20 text-xs font-medium px-3 py-1">
                            <i class="bi bi-clipboard-data text-[#E9C85A]"></i> Wajib Anggota Poktan
                        </span>

                        <div class="flex items-center gap-3.5 mt-4">
                            <span class="w-12 h-12 shrink-0 rounded-2xl bg-[#C9A227] text-[#1B4332] flex items-center justify-center text-xl">
                                <i class="bi bi-flower1"></i>
                            </span>
                            <h3 class="font-serif text-xl leading-snug">Rekomendasi Pupuk Bersubsidi</h3>
                        </div>

                        <p class="text-[#DCEBDD] mt-4 leading-relaxed text-sm">
                            Pengajuan kolektif kebutuhan pupuk bersubsidi 3 masa tanam (e-RDKK) oleh pengurus Poktan resmi untuk diverifikasi penyuluh dan UPTD.
                        </p>

                        <div class="mt-5 flex flex-wrap gap-2.5">
                            <a href="{{ $urlPupuk }}" class="inline-flex items-center gap-2 bg-[#C9A227] hover:bg-[#D8B23A] text-[#1B4332] text-sm font-semibold px-5 py-2.5 rounded-full transition">
                                {{ $labelPupuk }} <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-[#2D6A4F] font-semibold text-xs tracking-wide">PERSYARATAN E-RDKK</p>
                        <ul class="mt-4 space-y-3.5">
                            @foreach ($syaratPupuk as [$icon, $judul, $isi])
                                <li class="flex gap-3 items-start">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-sm">
                                        <i class="bi {{ $icon }}"></i>
                                    </span>
                                    <div>
                                        <p class="font-semibold text-sm text-[#14231C]">{{ $judul }}</p>
                                        <p class="text-xs text-[#5C6B62] mt-0.5 leading-relaxed">{{ $isi }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <p class="mt-5 text-xs text-[#5C6B62] bg-[#F5F3EC] rounded-xl px-3.5 py-2.5 leading-relaxed">
                        <i class="bi bi-shield-check text-[#2D6A4F]"></i>
                        Sesuai Permentan 10/2022 jo. 01/2024, wajib melalui Poktan disetujui.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= LAYANAN LAINNYA ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen bg-[#EEF3E7] py-16">
        <div class="max-w-6xl mx-auto px-6 reveal">
            <div class="text-center max-w-xl mx-auto">
                <p class="text-[#2D6A4F] font-semibold text-sm mb-2">LAYANAN & INFORMASI</p>
                <h2 class="font-serif text-3xl text-[#1B4332] leading-snug">Layanan pendukung lainnya</h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-10">
                @foreach ($layananList as $l)
                    @php $tag = $l['url'] ? 'a' : 'div'; @endphp
                    <{{ $tag }} @if ($l['url']) href="{{ $l['url'] }}" @endif
                        class="group block bg-white border border-[#E1DCC9] rounded-2xl p-6 transition hover:-translate-y-1 hover:shadow-lg hover:border-[#2D6A4F]">
                        <span class="w-12 h-12 rounded-xl bg-[#EAF2EC] text-[#1B4332] group-hover:bg-[#1B4332] group-hover:text-white flex items-center justify-center text-xl transition-colors">
                            <i class="bi {{ $l['icon'] }}"></i>
                        </span>
                        <h3 class="font-semibold text-[#14231C] mt-5">{{ $l['judul'] }}</h3>
                        <p class="text-sm text-[#5C6B62] mt-2 leading-relaxed">{{ $l['isi'] }}</p>
                        @if ($l['url'])
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#2D6A4F] mt-4">
                                {{ $l['label'] }} <i class="bi bi-arrow-right transition-transform group-hover:translate-x-1"></i>
                            </span>
                        @endif
                    </{{ $tag }}>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= ALUR LAYANAN ================= --}}
    <section class="py-16 reveal">
        <div class="text-center max-w-xl mx-auto">
            <p class="text-[#2D6A4F] font-semibold text-sm mb-2">ALUR PENGAJUAN ONLINE</p>
            <h2 class="font-serif text-3xl text-[#1B4332] leading-snug">Empat langkah mengurus layanan di UPTD</h2>
        </div>

        <div class="relative mt-12">
            <div class="hidden md:block absolute top-7 left-[12.5%] right-[12.5%] border-t-2 border-dashed border-[#D8D2B8]"></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
                @foreach ([
                    ['bi-person-plus', 'Daftar & Lengkapi Profil', 'Buat akun petani dengan NIK 16 digit yang valid, lalu bentuk atau gabung Poktan jika diperlukan.'],
                    ['bi-pencil-square', 'Ajukan Layanan Online', 'Pilih layanan Poktan, BBM Solar (mandiri/Poktan), atau e-RDKK Pupuk (khusus pengurus Poktan).'],
                    ['bi-patch-check', 'Verifikasi & Penilaian', 'Admin UPTD memeriksa kelengkapan syarat serta evaluasi kelayakan teknis sebelum penomoran surat.'],
                    ['bi-file-earmark-check', 'Dokumen Resmi Terbit', 'SK Poktan atau Surat Rekomendasi ditandatangani pimpinan dan siap diunduh langsung dari akun Anda.'],
                ] as $n => [$icon, $judul, $isi])
                    <div class="relative text-center">
                        <div class="relative mx-auto w-14 h-14 rounded-full bg-[#1B4332] text-white flex items-center justify-center text-xl ring-8 ring-[#F5F3EC] z-10">
                            <i class="bi {{ $icon }}"></i>
                            <span class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-[#C9A227] text-[#1B4332] text-xs font-bold flex items-center justify-center">{{ $n + 1 }}</span>
                        </div>
                        <p class="font-semibold text-[#14231C] mt-5">{{ $judul }}</p>
                        <p class="text-sm text-[#5C6B62] mt-1.5 leading-relaxed max-w-[15rem] mx-auto">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= KETENTUAN PENTING ================= --}}
    <section class="pb-16 reveal">
        <div class="grid md:grid-cols-2 gap-5">
            <div class="bg-white border border-[#E1DCC9] rounded-3xl p-7">
                <span class="w-12 h-12 rounded-xl bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-xl">
                    <i class="bi bi-arrow-repeat"></i>
                </span>
                <h3 class="font-serif text-xl text-[#1B4332] mt-4">Perpanjangan rekomendasi solar berkala</h3>
                <p class="text-sm text-[#5C6B62] mt-2 leading-relaxed">
                    Surat rekomendasi BBM Solar berlaku maksimal 3 bulan sesuai ketentuan BPH Migas. Setelah masa berlaku habis, Anda dapat memakai
                    fitur <span class="font-semibold text-[#1B4332]">Ajukan Cepat</span> untuk memperpanjang menggunakan data alsintan sebelumnya.
                </p>
            </div>

            <div class="bg-amber-50 border border-amber-200 rounded-3xl p-7">
                <span class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl">
                    <i class="bi bi-exclamation-triangle"></i>
                </span>
                <h3 class="font-serif text-xl text-amber-900 mt-4">Gunakan sesuai peruntukan</h3>
                <p class="text-sm text-amber-900/80 mt-2 leading-relaxed">
                    Solar dan pupuk bersubsidi hanya untuk kegiatan pertanian sesuai rekomendasi resmi. Penyalahgunaan maupun pengalihan kuota dapat dikenai sanksi
                    sesuai peraturan perundang-undangan.
                    <a href="{{ route('infopublik.informasi') }}" class="font-semibold underline underline-offset-2">Baca ketentuan selengkapnya</a>.
                </p>
            </div>
        </div>
    </section>

    {{-- ================= PENUTUP ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen bg-[#1B4332] text-white overflow-hidden">
        <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-[#2D6A4F]/40"></div>
        <div class="absolute -bottom-32 -left-20 w-96 h-96 rounded-full bg-[#C9A227]/10"></div>

        <div class="relative max-w-6xl mx-auto px-6 py-16 text-center reveal">
            <h2 class="font-serif text-3xl md:text-4xl leading-tight">Masih ada yang ingin ditanyakan?</h2>
            <p class="text-[#CFE3D6] mt-3 max-w-md mx-auto">Lihat jawaban pertanyaan umum atau hubungi UPTD Warungkondang langsung.</p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('faq') }}" class="inline-flex items-center gap-2 bg-[#C9A227] hover:bg-[#D8B23A] text-[#1B4332] font-semibold px-7 py-3 rounded-full transition">
                    Buka FAQ <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('hubungi') }}" class="inline-flex items-center gap-2 border border-white/60 hover:bg-white/10 text-white font-semibold px-7 py-3 rounded-full transition">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <script>
        (function () {
            const els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('in')); return; }
            const io = new IntersectionObserver((entries) => {
                entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
            }, { threshold: 0.12 });
            els.forEach(e => io.observe(e));
        })();
    </script>

@endsection