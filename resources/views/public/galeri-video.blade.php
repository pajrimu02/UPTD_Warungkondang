@extends('layouts.public')

@section('title', 'Galeri Video - UPTD Pelayanan Pertanian Warungkondang')

@section('content')

    <script>document.documentElement.classList.add('js')</script>
    <style>
        .js .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .7s ease; }
        .js .reveal.in { opacity: 1; transform: none; }
        .parallax-bg {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        @media (max-width: 768px) {
            .parallax-bg { background-attachment: scroll; }
        }
        @media (prefers-reduced-motion: reduce) {
            .js .reveal { opacity: 1; transform: none; transition: none; }
            .parallax-bg { background-attachment: scroll; }
        }
    </style>

    @php
        $videoBawaan = [
            [
                'id'        => 'zebrMaKQT3o',
                'kategori'  => 'Panen & Pascapanen',
                'durasi'    => '21:52',
                'tanggal'   => '06 November 2026',
                'judul'     => 'Panen Merica dan Rebung serta Perawatan Rumpun Bambu',
                'deskripsi' => 'Dokumentasi pemanenan merica pada musim kemarau, proses perendaman biji merica pascapanen, serta pemangkasan rebung agar tunas baru tumbuh produktif.',
            ],
            [
                'id'        => 'F7tyJlq71tI',
                'kategori'  => 'Budi Daya Lengkap',
                'durasi'    => '01:06:48',
                'tanggal'   => '27 Februari 2024',
                'judul'     => 'Rangkaian Lengkap Menanam, Pemupukan Organik, Panen hingga Pemasaran Hasil Tani',
                'deskripsi' => 'Panduan menyeluruh mulai dari penanaman kacang panjang, cabai, dan melon, pembuatan pupuk organik cair (POC) fermentasi, pengendalian hama, hingga pemasaran hasil panen.',
            ],
            [
                'id'        => 'scMcAeOGgLQ',
                'kategori'  => 'Hortikultura & Pasar',
                'durasi'    => '29:11',
                'tanggal'   => '29 Juli 2023',
                'judul'     => 'Panen Sayuran Sawi Hijau, Penanganan Pascapanen & Penjualan ke Pasar',
                'deskripsi' => 'Teknik pemanenan selektif sayuran sawi hijau, pencucian dan pengikatan standar pasar, serta penyiapan mulsa rumput pada bedengan tanaman hortikultura.',
            ],
            [
                'id'        => 'N2lmZ4m3Ebg',
                'kategori'  => 'Panen & Pascapanen',
                'durasi'    => '29:13',
                'tanggal'   => '14 Oktober 2026',
                'judul'     => 'Panen Singkong (Ubi Kayu) dan Pengolahan Gaplek Kering untuk Cadangan Pangan',
                'deskripsi' => 'Proses pemanenan umbi singkong, pengupasan, pencucian, pembelahan, serta penjemuran selama 7 hari sebagai cadangan pangan menghadapi musim kemarau.',
            ],
            [
                'id'        => 'w6KpT8seB6A',
                'kategori'  => 'Perawatan Musim Kemarau',
                'durasi'    => '22:09',
                'tanggal'   => '26 Agustus 2026',
                'judul'     => 'Sanitasi Lahan, Pencegahan Kebakaran Kebun & Penyiraman Tanaman Saat Kemarau',
                'deskripsi' => 'Langkah pembersihan rumput kering di sekitar lahan, penutupan serasah dengan tanah untuk mencegah kebakaran, serta penyiraman rutin tanaman terung di musim kering.',
            ],
            [
                'id'        => 'fe6I7hRog8o',
                'kategori'  => 'Pembibitan & Sambung Pucuk',
                'durasi'    => '25:56',
                'tanggal'   => '07 Mei 2026',
                'judul'     => 'Pembibitan Media Polibag & Teknik Sambung Batang Bawah (Grafting) Lada',
                'deskripsi' => 'Pemindahan bibit batang bawah ke media polibag, persiapan sambung pucuk (grafting) tanaman lada, serta perlindungan lahan umbi-umbian dari gangguan hama.',
            ],
        ];

        $ekstrakId = function (?string $url): ?string {
            if (! $url) return null;
            if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
                return $m[1];
            }
            return null;
        };

        $semua = collect($videoBawaan)->map(fn ($v) => [
            'id'        => $v['id'],
            'kategori'  => $v['kategori'],
            'durasi'    => $v['durasi'],
            'tanggal'   => $v['tanggal'],
            'judul'     => $v['judul'],
            'deskripsi' => $v['deskripsi'],
            'thumb'     => "https://img.youtube.com/vi/{$v['id']}/hqdefault.jpg",
            'embed'     => "https://www.youtube.com/embed/{$v['id']}?autoplay=1&rel=0",
            'watch'     => "https://www.youtube.com/watch?v={$v['id']}",
        ]);

        if (isset($data) && count($data) > 0) {
            $dariDb = collect($data)->map(function ($item) use ($ekstrakId) {
                $ytId = $ekstrakId($item->video_url ?? null);
                if (! $ytId) return null;
                return [
                    'id'        => $ytId,
                    'kategori'  => 'Dokumentasi UPTD',
                    'durasi'    => 'Video',
                    'tanggal'   => $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') : null,
                    'judul'     => $item->judul,
                    'deskripsi' => $item->deskripsi ?? 'Dokumentasi video kegiatan UPTD Pelayanan Pertanian Warungkondang.',
                    'thumb'     => "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg",
                    'embed'     => "https://www.youtube.com/embed/{$ytId}?autoplay=1&rel=0",
                    'watch'     => "https://www.youtube.com/watch?v={$ytId}",
                ];
            })->filter()->values();

            $semua = $dariDb->concat($semua)->values();
        }

        $kategoriList = $semua->pluck('kategori')->unique()->values();
        $featured = $semua->first();
    @endphp

    {{-- ================= PARALLAX HERO ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen -mt-10">
        <div class="relative h-[340px] md:h-[420px] overflow-hidden parallax-bg"
             style="background-image: url('{{ asset('storage/home/uptd.png') }}');">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1912]/95 via-[#0F1F17]/80 to-[#0F1F17]/40"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1912]/80 via-transparent to-transparent"></div>

            <div class="relative z-10 h-full max-w-6xl mx-auto px-6 flex flex-col justify-center">
                <nav class="flex items-center gap-2 text-xs text-white/70 mb-4" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                    <i class="bi bi-chevron-right text-[10px]"></i>
                    <span>Galeri</span>
                    <i class="bi bi-chevron-right text-[10px]"></i>
                    <span class="text-white">Galeri Video</span>
                </nav>

                <span class="inline-flex items-center gap-2 w-fit rounded-full bg-white/10 backdrop-blur border border-white/20 text-[#E9C85A] text-xs font-semibold px-3.5 py-1 mb-3">
                    <i class="bi bi-play-btn-fill"></i> AUDIO VISUAL & EDUKASI LAPANGAN
                </span>

                <h1 class="font-serif text-4xl md:text-5xl text-white leading-tight max-w-2xl">
                    Galeri Video Pertanian
                </h1>
                <p class="mt-3 text-white/80 text-sm md:text-base max-w-xl leading-relaxed">
                    Dokumentasi video praktik budi daya tanaman, pemupukan organik, perawatan lahan musim kemarau, hingga penanganan pascapanen.
                </p>
            </div>
        </div>
    </section>

    {{-- ================= VIDEO SOROTAN UTAMA (FEATURED) ================= --}}
    @if ($featured)
        <section class="relative -mt-12 z-20 max-w-6xl mx-auto reveal">
            <div class="bg-white border border-[#E1DCC9] rounded-3xl shadow-xl shadow-black/10 overflow-hidden grid lg:grid-cols-12">
                <div class="lg:col-span-7 relative group cursor-pointer bg-[#0B1912] aspect-video lg:aspect-auto min-h-[260px]"
                     onclick="bukaVideoModal(0)">
                    <img src="{{ $featured['thumb'] }}" alt="{{ $featured['judul'] }}"
                         class="w-full h-full object-cover opacity-90 transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>

                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="w-16 h-16 md:w-20 md:h-20 rounded-full bg-[#C9A227] group-hover:bg-[#D8B23A] text-[#1B4332] flex items-center justify-center text-3xl shadow-2xl transition transform group-hover:scale-110">
                            <i class="bi bi-play-fill ml-1"></i>
                        </span>
                    </div>

                    <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 rounded-full bg-[#1B4332]/90 backdrop-blur text-white text-xs font-semibold px-3.5 py-1">
                        <i class="bi bi-stars text-[#E9C85A]"></i> Video Pilihan
                    </span>
                    <span class="absolute bottom-4 right-4 rounded-lg bg-black/75 text-white text-xs font-medium px-2.5 py-1">
                        {{ $featured['durasi'] }}
                    </span>
                </div>

                <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-center">
                    <div class="flex items-center gap-2 text-xs text-[#2D6A4F] font-semibold">
                        <span>{{ $featured['kategori'] }}</span>
                        @if ($featured['tanggal'])
                            <span>•</span>
                            <span class="text-[#5C6B62] font-normal">{{ $featured['tanggal'] }}</span>
                        @endif
                    </div>

                    <h2 class="font-serif text-2xl text-[#1B4332] leading-snug mt-2">
                        {{ $featured['judul'] }}
                    </h2>
                    <p class="text-sm text-[#5C6B62] leading-relaxed mt-3">
                        {{ $featured['deskripsi'] }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <button type="button" onclick="bukaVideoModal(0)"
                                class="inline-flex items-center gap-2 bg-[#1B4332] hover:bg-[#153629] text-white text-sm font-semibold px-6 py-3 rounded-full transition">
                            <i class="bi bi-play-circle-fill"></i> Putar Video Sekarang
                        </button>
                        <a href="{{ $featured['watch'] }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C6B62] hover:text-[#1B4332] px-3 py-2">
                            Buka di YouTube <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= FILTER & DAFTAR VIDEO ================= --}}
    <section class="max-w-6xl mx-auto py-14 reveal">
        <div class="flex items-end justify-between flex-wrap gap-4 mb-6">
            <div>
                <p class="text-[#2D6A4F] font-semibold text-sm mb-1">KOLEKSI VIDEO ({{ $semua->count() }})</p>
                <h2 class="font-serif text-2xl md:text-3xl text-[#1B4332]">Dokumentasi Budi Daya & Lapangan</h2>
            </div>

            <div class="relative w-full sm:w-72">
                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-xs text-[#5C6B62]"></i>
                <input type="search" id="cari-video" placeholder="Cari judul atau topik video..."
                       class="w-full bg-white border border-[#E1DCC9] rounded-full pl-10 pr-4 py-2.5 text-xs sm:text-sm focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/20">
            </div>
        </div>

        {{-- Filter Kategori --}}
        <div class="flex flex-wrap gap-2 mb-8" role="group" aria-label="Filter kategori video">
            <button type="button" data-filter="semua"
                    class="video-tab inline-flex items-center gap-2 text-xs sm:text-sm font-semibold px-4 py-2 rounded-full border border-[#1B4332] bg-[#1B4332] text-white transition">
                Semua Video ({{ $semua->count() }})
            </button>
            @foreach ($kategoriList as $kat)
                <button type="button" data-filter="{{ strtolower($kat) }}"
                        class="video-tab inline-flex items-center gap-2 text-xs sm:text-sm font-semibold px-4 py-2 rounded-full border border-[#E1DCC9] bg-white text-[#5C6B62] hover:border-[#2D6A4F] transition">
                    {{ $kat }} ({{ $semua->where('kategori', $kat)->count() }})
                </button>
            @endforeach
        </div>

        {{-- Grid Video --}}
        <div id="video-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($semua as $idx => $v)
                <article data-video-card
                         data-kategori="{{ strtolower($v['kategori']) }}"
                         data-teks="{{ strtolower($v['kategori'].' '.$v['judul'].' '.$v['deskripsi']) }}"
                         class="group bg-white border border-[#E1DCC9] rounded-3xl overflow-hidden shadow-sm hover:-translate-y-1 hover:shadow-xl hover:border-[#2D6A4F] transition flex flex-col">

                    {{-- Thumbnail dengan Tombol Play --}}
                    <button type="button" onclick="bukaVideoModal({{ $idx }})"
                            class="relative aspect-video w-full bg-[#0F1F17] overflow-hidden text-left focus:outline-none">
                        <img src="{{ $v['thumb'] }}" alt="{{ $v['judul'] }}" loading="lazy"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent"></div>

                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="w-14 h-14 rounded-full bg-white/95 group-hover:bg-[#C9A227] text-[#1B4332] flex items-center justify-center text-2xl shadow-lg transition transform group-hover:scale-110">
                                <i class="bi bi-play-fill ml-0.5"></i>
                            </span>
                        </div>

                        <span class="absolute top-3 left-3 text-[11px] font-semibold rounded-full bg-[#1B4332]/90 text-white px-3 py-1">
                            {{ $v['kategori'] }}
                        </span>
                        <span class="absolute bottom-3 right-3 text-[11px] font-medium rounded-md bg-black/75 text-white px-2 py-0.5">
                            {{ $v['durasi'] }}
                        </span>
                    </button>

                    {{-- Info Video --}}
                    <div class="p-5 flex-1 flex flex-col">
                        @if ($v['tanggal'])
                            <p class="text-xs text-[#5C6B62] flex items-center gap-1.5 mb-1.5">
                                <i class="bi bi-calendar3 text-[#2D6A4F]"></i> {{ $v['tanggal'] }}
                            </p>
                        @endif

                        <h3 class="font-semibold text-[#14231C] text-base leading-snug line-clamp-2 group-hover:text-[#1B4332]">
                            {{ $v['judul'] }}
                        </h3>
                        <p class="text-xs sm:text-sm text-[#5C6B62] mt-2 leading-relaxed line-clamp-3 flex-1">
                            {{ $v['deskripsi'] }}
                        </p>

                        <div class="mt-4 pt-3 border-t border-[#E1DCC9] flex items-center justify-between">
                            <button type="button" onclick="bukaVideoModal({{ $idx }})"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B4332] hover:text-[#2D6A4F]">
                                <i class="bi bi-play-circle-fill"></i> Tonton Video
                            </button>
                            <a href="{{ $v['watch'] }}" target="_blank" rel="noopener"
                               class="text-xs text-[#5C6B62] hover:text-[#14231C]" title="Buka di YouTube">
                                YouTube <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div id="video-kosong" class="hidden bg-white border border-[#E1DCC9] rounded-3xl px-6 py-14 text-center">
            <i class="bi bi-camera-video-off text-3xl text-[#5C6B62]"></i>
            <p class="font-semibold text-[#14231C] mt-3">Video tidak ditemukan</p>
            <p class="text-sm text-[#5C6B62] mt-1">Coba kata kunci lain atau pilih tab "Semua Video".</p>
        </div>
    </section>

    {{-- ================= PARALLAX CALLOUT BANNER ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen overflow-hidden parallax-bg"
             style="background-image: url('{{ asset('storage/home/uptd.png') }}');">
        <div class="absolute inset-0 bg-[#1B4332]/90"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-16 text-center text-white reveal">
            <p class="text-[#E9C85A] font-semibold text-xs uppercase tracking-widest mb-2">DOKUMENTASI & EDUKASI TERPADU</p>
            <h2 class="font-serif text-3xl md:text-4xl leading-tight">Lihat juga dokumentasi foto & panduan teknis budi daya</h2>
            <p class="text-[#CFE3D6] text-sm md:text-base mt-3 max-w-xl mx-auto">
                Pelajari 39 dokumentasi foto kegiatan lapangan dan 24 panduan lengkap pemupukan, alsintan, dan pengendalian hama.
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('galeri.foto') }}" class="inline-flex items-center gap-2 bg-[#C9A227] hover:bg-[#D8B23A] text-[#1B4332] font-semibold px-7 py-3 rounded-full transition">
                    <i class="bi bi-images"></i> Buka Galeri Foto
                </a>
                <a href="{{ route('infopublik.edukasi') }}" class="inline-flex items-center gap-2 border border-white/60 hover:bg-white/10 text-white font-semibold px-7 py-3 rounded-full transition">
                    <i class="bi bi-book"></i> Panduan Edukasi
                </a>
            </div>
        </div>
    </section>

    {{-- ================= MODAL LIGHTBOX PEMUTAR VIDEO ================= --}}
    <div id="videoModal" class="hidden fixed inset-0 z-[70] bg-[#0B1511]/95 backdrop-blur-sm items-center justify-center p-4"
         onclick="if(event.target===this) tutupVideoModal()">
        <div class="relative w-full max-w-4xl bg-[#14231C] border border-white/15 rounded-3xl overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-white/10 text-white">
                <div class="min-w-0 pr-4">
                    <p id="vm-kategori" class="text-[11px] font-semibold uppercase tracking-wider text-[#E9C85A]"></p>
                    <h3 id="vm-judul" class="text-sm sm:text-base font-semibold truncate"></h3>
                </div>
                <button type="button" onclick="tutupVideoModal()" aria-label="Tutup pemutar video"
                        class="w-9 h-9 shrink-0 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="aspect-video bg-black">
                <iframe id="vm-iframe" src="" class="w-full h-full" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
            </div>

            <div class="px-5 py-4 bg-[#0F1F17] text-white/80 text-xs sm:text-sm flex items-center justify-between gap-4 flex-wrap">
                <p id="vm-deskripsi" class="flex-1 line-clamp-2"></p>
                <a id="vm-watch" href="#" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 shrink-0 bg-white/10 hover:bg-white/20 text-white text-xs font-semibold px-4 py-2 rounded-full transition">
                    Tonton di YouTube <i class="bi bi-box-arrow-up-right"></i>
                </a>
            </div>
        </div>
    </div>

    <script>
        const daftarVideo = @json($semua);

        function bukaVideoModal(idx) {
            const v = daftarVideo[idx];
            if (!v) return;

            document.getElementById('vm-kategori').textContent = v.kategori + (v.tanggal ? ' · ' + v.tanggal : '');
            document.getElementById('vm-judul').textContent = v.judul;
            document.getElementById('vm-deskripsi').textContent = v.deskripsi;
            document.getElementById('vm-watch').href = v.watch;
            document.getElementById('vm-iframe').src = v.embed;

            const modal = document.getElementById('videoModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function tutupVideoModal() {
            const modal = document.getElementById('videoModal');
            document.getElementById('vm-iframe').src = '';
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutupVideoModal();
        });

        // Reveal animation
        (function () {
            const els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('in')); }
            else {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
                }, { threshold: 0.1 });
                els.forEach(e => io.observe(e));
            }

            // Filter & Pencarian
            const tabs = document.querySelectorAll('.video-tab');
            const cards = document.querySelectorAll('[data-video-card]');
            const cari = document.getElementById('cari-video');
            const kosong = document.getElementById('video-kosong');
            let aktif = 'semua';

            function terapkanFilter() {
                const q = cari ? cari.value.trim().toLowerCase() : '';
                let tampil = 0;

                cards.forEach((card) => {
                    const cocokKat = aktif === 'semua' || card.dataset.kategori === aktif;
                    const cocokTeks = !q || card.dataset.teks.includes(q);
                    const muncul = cocokKat && cocokTeks;

                    card.classList.toggle('hidden', !muncul);
                    if (muncul) tampil++;
                });

                if (kosong) kosong.classList.toggle('hidden', tampil > 0);
            }

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    aktif = tab.dataset.filter;
                    tabs.forEach((t) => {
                        const on = t === tab;
                        t.classList.toggle('bg-[#1B4332]', on);
                        t.classList.toggle('text-white', on);
                        t.classList.toggle('border-[#1B4332]', on);
                        t.classList.toggle('bg-white', !on);
                        t.classList.toggle('text-[#5C6B62]', !on);
                        t.classList.toggle('border-[#E1DCC9]', !on);
                    });
                    terapkanFilter();
                });
            });

            if (cari) cari.addEventListener('input', terapkanFilter);
        })();
    </script>

@endsection