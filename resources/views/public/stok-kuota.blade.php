@extends('layouts.public')

@section('title', 'Info Penyalur & Kuota Subsidi - UPTD Pelayanan Pertanian Warungkondang')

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
        $kiosList = collect(config('kios_pupuk', []));
        $spbuNama = config('uptd.default_tempat_pengambilan', 'SPBU Pertamina Wilayah Warungkondang');
        $spbuNomor = config('uptd.default_nomor_penyalur', '-');
        $spbuAlamat = config('uptd.default_alamat_penyalur', 'Kecamatan Warungkondang, Kabupaten Cianjur');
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
                    <span class="text-white">Info Kuota & Penyalur</span>
                </nav>
                <h1 class="font-serif text-4xl md:text-5xl text-white leading-tight">Info Kuota & Penyalur</h1>
                <p class="mt-3 text-[#E9C85A] font-medium text-lg">Mekanisme kuota nasional & titik penebusan resmi</p>
                <p class="mt-2 text-white/80 text-sm max-w-xl">
                    Panduan lokasi SPBU penyalur BBM Solar (XStar BPH Migas) dan Kios Pengecer Resmi Pupuk Bersubsidi (e-RDKK) di Kecamatan Warungkondang.
                </p>
            </div>
        </div>
    </section>

    {{-- ================= MEKANISME KUOTA NASIONAL ================= --}}
    <section class="py-14 reveal">
        <div class="mb-7">
            <p class="text-[#2D6A4F] font-semibold text-sm mb-1">MEKANISME KUOTA</p>
            <h2 class="font-serif text-2xl md:text-3xl text-[#1B4332]">Ketentuan kuota Solar & Pupuk bersubsidi</h2>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            {{-- Kartu Solar --}}
            <div class="relative bg-[#1B4332] text-white rounded-3xl p-7 md:p-8 overflow-hidden shadow-xl shadow-[#1B4332]/15">
                <div class="absolute -top-14 -right-14 w-48 h-48 rounded-full bg-[#2D6A4F]/50"></div>
                <div class="relative flex flex-col h-full">
                    <div class="flex items-center gap-3">
                        <span class="w-12 h-12 rounded-2xl bg-[#C9A227] text-[#1B4332] flex items-center justify-center text-xl">
                            <i class="bi bi-fuel-pump"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-[#E9C85A]">BBM Solar (JBT)</p>
                            <p class="text-xs text-[#CFE3D6]">Terintegrasi XStar BPH Migas</p>
                        </div>
                    </div>

                    <h3 class="font-serif text-xl md:text-2xl mt-5 leading-snug">Kuota berbasis rekomendasi & mesin</h3>
                    <p class="text-[#CFE3D6] text-sm mt-2 leading-relaxed">
                        UPTD tidak menyimpan stok fisik BBM. Kuota liter per minggu ditetapkan pada Surat Rekomendasi berdasarkan jumlah dan daya alat mesin pertanian (alsintan), lalu ditebus langsung di SPBU penunjuk menggunakan QR Code / kartu kendali.
                    </p>

                    <div class="mt-5 pt-4 border-t border-white/15 flex flex-wrap gap-2 text-xs">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/20 px-3 py-1.5">
                            <i class="bi bi-calendar-check text-[#E9C85A]"></i> Berlaku maks. 3 bulan
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/20 px-3 py-1.5">
                            <i class="bi bi-shop text-[#E9C85A]"></i> Penebusan di SPBU Resmi
                        </span>
                    </div>
                </div>
            </div>

            {{-- Kartu Pupuk --}}
            <div class="relative bg-[#2D6A4F] text-white rounded-3xl p-7 md:p-8 overflow-hidden shadow-xl shadow-[#1B4332]/15">
                <div class="absolute -top-14 -right-14 w-48 h-48 rounded-full bg-[#7FA650]/40"></div>
                <div class="relative flex flex-col h-full">
                    <div class="flex items-center gap-3">
                        <span class="w-12 h-12 rounded-2xl bg-[#C9A227] text-[#1B4332] flex items-center justify-center text-xl">
                            <i class="bi bi-flower1"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-[#E9C85A]">Pupuk Bersubsidi</p>
                            <p class="text-xs text-[#DCEBDD]">Terintegrasi e-RDKK Kementan</p>
                        </div>
                    </div>

                    <h3 class="font-serif text-xl md:text-2xl mt-5 leading-snug">Kuota berbasis NIK & luas lahan e-RDKK</h3>
                    <p class="text-[#DCEBDD] text-sm mt-2 leading-relaxed">
                        Alokasi pupuk (Urea, NPK, NPK Formula, Organik, ZA) ditetapkan per musim tanam berdasarkan luas garapan maksimal 2 ha di Kelompok Tani. Penebusan dilakukan di Kios Pengecer Resmi sesuai wilayah desa dengan membawa KTP asli.
                    </p>

                    <div class="mt-5 pt-4 border-t border-white/15 flex flex-wrap gap-2 text-xs">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/20 px-3 py-1.5">
                            <i class="bi bi-person-vcard text-[#E9C85A]"></i> Tebus berbasis NIK KTP
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/20 px-3 py-1.5">
                            <i class="bi bi-geo-alt text-[#E9C85A]"></i> Kios Pengecer Wilayah Desa
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= DAFTAR PENYALUR RESMI ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen bg-[#EEF3E7] py-16">
        <div class="max-w-6xl mx-auto px-6 reveal">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="text-[#2D6A4F] font-semibold text-sm mb-1">TITIK PENEBUSAN RESMI</p>
                <h2 class="font-serif text-2xl md:text-3xl text-[#1B4332]">SPBU Penyalur & Kios Pupuk Kecamatan Warungkondang</h2>
                <p class="text-sm text-[#5C6B62] mt-2">Lokasi penebusan resmi yang tercantum pada Surat Rekomendasi UPTD sesuai jenis subsidi.</p>
            </div>

            <div class="space-y-10">

                {{-- KELOMPOK 1: PENYALUR BBM SOLAR --}}
                <div class="bg-white border border-[#E1DCC9] rounded-3xl p-6 md:p-8 shadow-sm">
                    <div class="flex items-center justify-between flex-wrap gap-3 pb-5 mb-6 border-b border-[#E1DCC9]">
                        <div class="flex items-center gap-3.5">
                            <span class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/60 flex items-center justify-center text-xl shrink-0">
                                <i class="bi bi-fuel-pump-fill"></i>
                            </span>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">BBM Solar (JBT)</span>
                                <h3 class="font-serif text-xl text-[#1B4332]">SPBU Penyalur Resmi Pertanian</h3>
                            </div>
                        </div>
                        <span class="text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3.5 py-1.5 rounded-full">
                            Terintegrasi XStar BPH Migas
                        </span>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4 items-center bg-[#FAF9F5] border border-[#E1DCC9] rounded-2xl p-5">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h4 class="font-semibold text-base text-[#14231C]">{{ $spbuNama }}</h4>
                                @if ($spbuNomor && $spbuNomor !== '-')
                                    <span class="text-xs font-semibold bg-amber-100 text-amber-900 rounded-full px-2.5 py-0.5">
                                        No. Penyalur: {{ $spbuNomor }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm text-[#5C6B62] mt-2 flex items-start gap-2">
                                <i class="bi bi-geo-alt-fill text-[#2D6A4F] mt-0.5 shrink-0"></i>
                                <span>{{ $spbuAlamat }}</span>
                            </p>
                        </div>

                        <div class="md:border-l md:border-[#E1DCC9] md:pl-5 text-xs text-[#5C6B62] space-y-1.5">
                            <p class="font-semibold text-[#14231C]">Ketentuan Penebusan di SPBU:</p>
                            <p>• Bawa Surat Rekomendasi asli / cetak PDF dari UPTD yang masih berlaku.</p>
                            <p>• Pembelian dilakukan menggunakan wadah/jerigen atau tangki alsintan sesuai surat.</p>
                        </div>
                    </div>
                </div>

                {{-- KELOMPOK 2: KIOS PENGECER PUPUK --}}
                <div class="bg-white border border-[#E1DCC9] rounded-3xl p-6 md:p-8 shadow-sm">
                    <div class="flex items-center justify-between flex-wrap gap-3 pb-5 mb-6 border-b border-[#E1DCC9]">
                        <div class="flex items-center gap-3.5">
                            <span class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-200/60 flex items-center justify-center text-xl shrink-0">
                                <i class="bi bi-flower1"></i>
                            </span>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Pupuk Bersubsidi (e-RDKK)</span>
                                <h3 class="font-serif text-xl text-[#1B4332]">Kios Pengecer Resmi Wilayah Desa</h3>
                            </div>
                        </div>
                        <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 px-3.5 py-1.5 rounded-full">
                            {{ $kiosList->count() }} Kios Terdaftar
                        </span>
                    </div>

                    @if ($kiosList->isNotEmpty())
                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($kiosList as $kios)
                                <div class="bg-[#FAF9F5] border border-[#E1DCC9] hover:border-[#2D6A4F] rounded-2xl p-5 flex flex-col justify-between transition">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="w-9 h-9 rounded-xl bg-white border border-[#E1DCC9] text-emerald-700 flex items-center justify-center">
                                                <i class="bi bi-shop"></i>
                                            </span>
                                            @if (! empty($kios['kode']))
                                                <span class="text-[11px] font-semibold bg-white border border-[#E1DCC9] text-[#5C6B62] rounded-full px-2.5 py-0.5">
                                                    Kode: {{ $kios['kode'] }}
                                                </span>
                                            @endif
                                        </div>
                                        <h4 class="font-semibold text-[#14231C]">{{ $kios['nama'] ?? 'Kios Pengecer Resmi' }}</h4>
                                        @if (! empty($kios['desa']) || ! empty($kios['alamat']))
                                            <p class="text-xs text-[#5C6B62] mt-1.5 leading-relaxed flex items-start gap-1.5">
                                                <i class="bi bi-geo-alt text-[#2D6A4F] mt-0.5 shrink-0"></i>
                                                <span>{{ $kios['alamat'] ?? ('Wilayah Desa ' . $kios['desa']) }}</span>
                                            </p>
                                        @endif
                                    </div>
                                    <div class="mt-4 pt-3 border-t border-[#E1DCC9] flex items-center justify-between text-[11px] text-[#2D6A4F] font-medium">
                                        <span>Penyalur e-RDKK Resmi</span>
                                        <i class="bi bi-patch-check-fill"></i>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl bg-[#FAF9F5] border border-dashed border-[#E1DCC9] p-6 text-center text-sm text-[#5C6B62]">
                            Daftar kios pengecer resmi disesuaikan dengan wilayah desa masing-masing Kelompok Tani (Poktan).
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

    {{-- ================= PENUTUP ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen bg-[#1B4332] text-white overflow-hidden">
        <div class="relative max-w-6xl mx-auto px-6 py-16 text-center reveal">
            <h2 class="font-serif text-3xl md:text-4xl leading-tight">Siap mengajukan surat rekomendasi?</h2>
            <p class="text-[#CFE3D6] mt-3 max-w-md mx-auto">Cek syarat pengajuan Poktan, BBM Solar, dan e-RDKK Pupuk secara online.</p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('infopublik.pelayanan') }}" class="inline-flex items-center gap-2 bg-[#C9A227] hover:bg-[#D8B23A] text-[#1B4332] font-semibold px-7 py-3 rounded-full transition">
                    Lihat Pelayanan <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('hubungi') }}" class="inline-flex items-center gap-2 border border-white/60 hover:bg-white/10 text-white font-semibold px-7 py-3 rounded-full transition">
                    Hubungi UPTD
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