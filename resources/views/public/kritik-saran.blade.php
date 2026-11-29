@extends('layouts.public')

@section('title', 'Ulasan, Kritik & Saran - UPTD Pertanian Warungkondang')

@section('content')

    <script>document.documentElement.classList.add('js')</script>
    <style>
        .js .reveal { opacity: 0; transform: translateY(16px); transition: opacity .65s ease, transform .65s ease; }
        .js .reveal.in { opacity: 1; transform: none; }
        .hero-fade { animation: heroUp .85s ease both; }
        @keyframes heroUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: none; } }
        .isi-clamp { display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; }
        @media (prefers-reduced-motion: reduce) {
            .js .reveal { opacity: 1; transform: none; transition: none; }
            .hero-fade { animation: none; }
        }
    </style>

    @php
        $items = $data instanceof \Illuminate\Pagination\AbstractPaginator ? $data->getCollection() : collect($data);

        $kategoriMeta = [
            'poktan'      => ['label' => 'Kelembagaan Poktan', 'icon' => 'bi-people-fill',   'warna' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'surat'       => ['label' => 'Layanan Surat',      'icon' => 'bi-envelope-paper','warna' => 'bg-sky-50 text-sky-700 border-sky-200'],
            'pupuk_solar' => ['label' => 'Pupuk & BBM Solar',  'icon' => 'bi-fuel-pump',     'warna' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'lainnya'     => ['label' => 'Umum & Lainnya',     'icon' => 'bi-chat-dots',     'warna' => 'bg-[#EAF2EC] text-[#2D6A4F] border-[#C9DEC9]'],
        ];

        $total      = $statistik['total'] ?? $items->count();
        $rataRating = $statistik['rata_rating'] ?? 5.0;
        $terjawab   = $statistik['terjawab'] ?? $items->where('status', 'ditanggapi')->count();
        $isAdmin    = auth()->check() && auth()->user()->role === 'admin';
    @endphp

    {{-- ================= HERO PUBLIK ================= --}}
    <section class="relative left-1/2 -translate-x-1/2 w-screen -mt-10 bg-[#1B4332] text-white overflow-hidden">
        <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-[#2D6A4F]/40"></div>
        <div class="absolute -bottom-32 -left-20 w-96 h-96 rounded-full bg-[#C9A227]/10"></div>

        <div class="relative max-w-5xl mx-auto px-6 py-16 md:py-20 text-center">
            <div class="hero-fade">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur border border-white/20 text-white text-xs font-medium px-4 py-1.5">
                    <i class="bi bi-star-fill text-[#E9C85A]"></i>
                    Ulasan Publik & Aspirasi Pelayanan UPTD Warungkondang
                </span>

                <h1 class="font-serif text-4xl md:text-5xl leading-[1.12] mt-5">
                    Ulasan, Kritik & <span class="text-[#E9C85A]">Saran Petani</span>
                </h1>
                <p class="mt-4 text-[#CFE3D6] leading-relaxed max-w-2xl mx-auto">
                    Bagikan penilaian bintang dan pengalaman Anda menggunakan layanan UPTD Pertanian Kecamatan Warungkondang secara terbuka.
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="#form-ulasan" class="inline-flex items-center gap-2.5 bg-[#C9A227] hover:bg-[#D8B23A] text-[#1B4332] font-semibold px-7 py-3.5 rounded-full shadow-lg shadow-black/15 transition">
                        <i class="bi bi-star-half"></i> Beri Rating & Tulis Ulasan
                    </a>
                    @if ($isAdmin)
                        <a href="{{ route('admin.kritiksaran.index') }}" class="inline-flex items-center gap-2 border border-white/50 hover:bg-white/10 text-white font-semibold px-6 py-3.5 rounded-full transition">
                            <i class="bi bi-shield-lock"></i> Panel Kelola Admin
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ================= RINGKASAN RATING & STATISTIK ================= --}}
    <section class="relative -mt-8 z-10 max-w-5xl mx-auto reveal">
        <div class="bg-white border border-[#E1DCC9] rounded-3xl shadow-xl shadow-black/5 grid grid-cols-2 md:grid-cols-4 md:divide-x divide-[#E1DCC9] text-center">
            <div class="py-6 px-4">
                <div class="flex items-center justify-center gap-1.5">
                    <span class="font-serif text-3xl text-[#1B4332]">{{ number_format($rataRating, 1) }}</span>
                    <i class="bi bi-star-fill text-xl text-[#C9A227]"></i>
                </div>
                <p class="text-xs font-medium text-[#5C6B62] mt-1">Rata-rata Penilaian</p>
            </div>
            <div class="py-6 px-4">
                <p class="font-serif text-3xl text-[#1B4332]">{{ $total }}</p>
                <p class="text-xs font-medium text-[#5C6B62] mt-1">Total Ulasan Masuk</p>
            </div>
            <div class="py-6 px-4">
                <p class="font-serif text-3xl text-[#1B4332]">{{ $terjawab }}</p>
                <p class="text-xs font-medium text-[#5C6B62] mt-1">Dibalas Resmi UPTD</p>
            </div>
            <div class="py-6 px-4">
                <p class="font-serif text-3xl text-[#1B4332]">{{ $total > 0 ? round(($terjawab / $total) * 100) : 100 }}%</p>
                <p class="text-xs font-medium text-[#5C6B62] mt-1">Tingkat Respons</p>
            </div>
        </div>
    </section>

    {{-- ================= FORM TULIS ULASAN PUBLIK (SEMUA ORANG / AKUN) ================= --}}
    <section id="form-ulasan" class="max-w-5xl mx-auto pt-12 reveal">
        @if (session('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 text-sm text-emerald-900 flex items-center gap-3">
                <i class="bi bi-check-circle-fill text-lg text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 px-5 py-4 text-sm text-red-900">
                <p class="font-semibold mb-1">Periksa kembali isian Anda:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border border-[#E1DCC9] rounded-3xl p-6 sm:p-8 shadow-sm">
            <div class="flex items-center justify-between flex-wrap gap-3 pb-5 border-b border-[#E1DCC9]">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#2D6A4F]">Formulir Terbuka</span>
                    <h2 class="font-serif text-2xl text-[#1B4332] mt-0.5">Tulis Ulasan & Penilaian Layanan</h2>
                </div>

                @auth
                    <span class="inline-flex items-center gap-2 text-xs font-semibold bg-[#EAF2EC] text-[#1B4332] border border-[#C9DEC9] px-3.5 py-1.5 rounded-full">
                        <i class="bi bi-person-check-fill text-[#2D6A4F]"></i>
                        Mengirim sebagai: {{ auth()->user()->name }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 text-xs font-medium bg-[#FAF9F5] text-[#5C6B62] border border-[#E1DCC9] px-3.5 py-1.5 rounded-full">
                        <i class="bi bi-globe2 text-[#2D6A4F]"></i>
                        Mode Publik (Tanpa Login) · <a href="{{ route('login') }}" class="text-[#1B4332] font-semibold underline ml-1">Masuk Akun</a>
                    </span>
                @endauth
            </div>

            <form action="{{ route('kritiksaran.store') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                {{-- Pilih Rating Bintang Interaktif --}}
                <div>
                    <label class="block text-xs font-semibold text-[#14231C] mb-2">
                        Penilaian Kepuasan Layanan <span class="text-red-600">*</span>
                    </label>
                    <div class="flex items-center gap-3 flex-wrap">
                        <div id="star-picker" class="inline-flex items-center gap-1.5" role="radiogroup" aria-label="Pilih rating 1 sampai 5 bintang">
                            @for ($b = 1; $b <= 5; $b++)
                                <button type="button" data-star="{{ $b }}"
                                        class="star-btn text-2xl sm:text-3xl transition transform hover:scale-110 focus:outline-none text-[#C9A227]"
                                        aria-label="{{ $b }} Bintang">
                                    <i class="bi bi-star-fill"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" id="rating-input" value="{{ old('rating', 5) }}">
                        <span id="rating-label" class="text-xs font-semibold text-[#1B4332] bg-[#EAF2EC] px-3 py-1 rounded-full">
                            5 / 5 · Sangat Puas
                        </span>
                    </div>
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    @guest
                        <div>
                            <label for="nama_pengirim" class="block text-xs font-semibold text-[#14231C] mb-1.5">
                                Nama Lengkap <span class="text-red-600">*</span>
                            </label>
                            <input type="text" id="nama_pengirim" name="nama_pengirim" value="{{ old('nama_pengirim') }}" required
                                   placeholder="Contoh: Asep Suryana"
                                   class="w-full rounded-xl border border-[#E1DCC9] bg-[#FAF9F5] focus:bg-white px-4 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                        </div>
                        <div>
                            <label for="email_pengirim" class="block text-xs font-semibold text-[#14231C] mb-1.5">
                                Email / No. WA <span class="text-[#8C9086] font-normal">(Opsional)</span>
                            </label>
                            <input type="email" id="email_pengirim" name="email_pengirim" value="{{ old('email_pengirim') }}"
                                   placeholder="nama@email.com"
                                   class="w-full rounded-xl border border-[#E1DCC9] bg-[#FAF9F5] focus:bg-white px-4 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                        </div>
                    @endguest

                    <div class="{{ auth()->check() ? 'sm:col-span-3' : '' }}">
                        <label for="kategori" class="block text-xs font-semibold text-[#14231C] mb-1.5">
                            Topik Layanan <span class="text-red-600">*</span>
                        </label>
                        <select id="kategori" name="kategori" required
                                class="w-full rounded-xl border border-[#E1DCC9] bg-[#FAF9F5] focus:bg-white px-4 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                            <option value="poktan" @selected(old('kategori') === 'poktan')>Kelembagaan Kelompok Tani (Poktan)</option>
                            <option value="surat" @selected(old('kategori') === 'surat')>Pelayanan Surat Rekomendasi</option>
                            <option value="pupuk_solar" @selected(old('kategori') === 'pupuk_solar')>Pupuk Bersubsidi & BBM Solar</option>
                            <option value="lainnya" @selected(old('kategori', 'lainnya') === 'lainnya')>Umum & Lainnya</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="isi" class="block text-xs font-semibold text-[#14231C] mb-1.5">
                        Ulasan, Kritik, atau Saran Anda <span class="text-red-600">*</span>
                    </label>
                    <textarea id="isi" name="isi" rows="3" required
                              placeholder="Ceritakan pengalaman Anda saat mengurus Poktan, surat rekomendasi solar, pupuk e-RDKK, atau sampaikan saran perbaikan layanan..."
                              class="w-full rounded-2xl border border-[#E1DCC9] bg-[#FAF9F5] focus:bg-white px-4 py-3 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">{{ old('isi') }}</textarea>
                </div>

                <div class="flex items-center justify-between flex-wrap gap-3 pt-1">
                    <p class="text-xs text-[#5C6B62]">
                        <i class="bi bi-info-circle text-[#2D6A4F]"></i>
                        Ulasan yang dikirim langsung tampil di daftar publik dan akan ditanggapi oleh Admin UPTD.
                    </p>
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#1B4332] hover:bg-[#153629] text-white text-sm font-semibold px-6 py-3 rounded-full transition">
                        <i class="bi bi-send-fill"></i> Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- ================= DAFTAR ULASAN & BALASAN ADMIN ================= --}}
    <section class="max-w-5xl mx-auto pt-10 pb-16">

        {{-- Bar Filter & Pencarian --}}
        <div class="bg-white border border-[#E1DCC9] rounded-2xl p-4 mb-6 flex flex-col md:flex-row md:items-center gap-3 reveal">
            <div class="flex flex-wrap gap-2" id="filter-chips">
                <button type="button" data-filter="semua"
                        class="chip inline-flex items-center gap-1.5 text-xs font-semibold px-4 py-2 rounded-full border border-[#1B4332] bg-[#1B4332] text-white transition">
                    Semua ({{ $total }})
                </button>
                @foreach ($kategoriMeta as $key => $meta)
                    <button type="button" data-filter="{{ $key }}"
                            class="chip inline-flex items-center gap-1.5 text-xs font-semibold px-4 py-2 rounded-full border border-[#E1DCC9] bg-[#FAF9F4] text-[#5C6B62] hover:border-[#2D6A4F] transition">
                        <i class="bi {{ $meta['icon'] }}"></i> {{ $meta['label'] }}
                    </button>
                @endforeach
            </div>

            <div class="relative md:ml-auto md:w-64">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-[#5C6B62]"></i>
                <input type="text" id="cari" placeholder="Cari ulasan atau balasan..."
                       class="w-full pl-9 pr-4 py-2 rounded-full border border-[#E1DCC9] bg-[#FAF9F4] focus:bg-white text-xs focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
            </div>
        </div>

        @if ($items->isEmpty())
            <div class="bg-white border border-[#E1DCC9] rounded-3xl px-6 py-16 text-center reveal">
                <span class="w-16 h-16 rounded-full bg-[#EAF2EC] text-[#2D6A4F] flex items-center justify-center text-2xl mx-auto">
                    <i class="bi bi-chat-square-heart"></i>
                </span>
                <p class="font-serif text-xl text-[#1B4332] mt-4">Belum ada ulasan yang masuk</p>
                <p class="text-sm text-[#5C6B62] mt-1 max-w-md mx-auto">
                    Jadilah orang pertama yang memberikan penilaian bintang dan masukan melalui formulir di atas.
                </p>
            </div>
        @else
            <div class="space-y-5" id="grid-kritik">
                @foreach ($items as $item)
                    @php
                        $meta       = $kategoriMeta[$item->kategori] ?? $kategoriMeta['lainnya'];
                        $namaTampil = $item->user?->name ?? $item->nama_pengirim ?? 'Pengunjung Publik';
                        $inisial    = mb_strtoupper(mb_substr(trim($namaTampil), 0, 1));
                        $bintang    = max(1, min(5, (int) ($item->rating ?? 5)));
                    @endphp
                    <article
                        class="kritik-card bg-white border border-[#E1DCC9] rounded-3xl p-5 sm:p-7 hover:border-[#2D6A4F]/60 shadow-sm transition reveal"
                        data-kategori="{{ $item->kategori }}"
                        data-teks="{{ strtolower($namaTampil.' '.$item->isi.' '.$item->tanggapan_admin) }}"
                    >
                        {{-- Komentar Utama --}}
                        <div class="flex items-start gap-3.5">
                            <div class="w-11 h-11 shrink-0 rounded-full {{ $item->user_id ? 'bg-[#1B4332] text-white' : 'bg-[#F6EDC9] text-[#7A5C12]' }} font-bold text-sm flex items-center justify-center">
                                {{ $inisial }}
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-semibold text-sm text-[#14231C]">{{ $namaTampil }}</span>
                                        @if ($item->user_id)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-[#EAF2EC] text-[#1B4332]">
                                                <i class="bi bi-patch-check-fill text-[#2D6A4F]"></i> Akun Terdaftar
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-[#F5F3EC] text-[#5C6B62]">
                                                <i class="bi bi-person"></i> Pengunjung Publik
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-[#8C9086]">{{ $item->created_at->diffForHumans() }} · {{ $item->created_at->translatedFormat('d M Y') }}</span>
                                </div>

                                {{-- Rating Bintang + Tag Kategori --}}
                                <div class="flex items-center gap-3 flex-wrap mt-2">
                                    <div class="inline-flex items-center gap-0.5 text-sm" aria-label="Rating {{ $bintang }} dari 5 bintang">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <i class="bi {{ $s <= $bintang ? 'bi-star-fill text-[#C9A227]' : 'bi-star text-[#D8D2B8]' }}"></i>
                                        @endfor
                                    </div>

                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold rounded-full px-2.5 py-0.5 border {{ $meta['warna'] }}">
                                        <i class="bi {{ $meta['icon'] }}"></i> {{ $meta['label'] }}
                                    </span>
                                </div>

                                {{-- Isi Ulasan --}}
                                <p class="isi-text isi-clamp text-[#14231C] text-[15px] leading-relaxed mt-3 whitespace-pre-line">{{ $item->isi }}</p>
                                <button type="button" class="toggle-isi hidden text-xs font-semibold text-[#2D6A4F] hover:underline mt-1.5">Baca selengkapnya</button>
                            </div>
                        </div>

                        {{-- Balasan Resmi UPTD --}}
                        @if ($item->tanggapan_admin)
                            <div class="mt-4 ml-4 sm:ml-14 pl-4 sm:pl-5 border-l-2 border-[#2D6A4F]/40">
                                <div class="rounded-2xl bg-[#F4F8F5] border border-[#DCE8DF] p-4 sm:p-5">
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <div class="flex items-center gap-2">
                                            <span class="w-6 h-6 rounded-full bg-[#1B4332] text-white text-xs flex items-center justify-center">
                                                <i class="bi bi-patch-check-fill"></i>
                                            </span>
                                            <span class="text-xs font-bold text-[#1B4332]">Balasan Resmi UPTD Warungkondang</span>
                                        </div>
                                        <span class="text-[11px] text-[#5C6B62]">
                                            Dibalas {{ ($item->ditanggapi_pada ?? $item->updated_at)->translatedFormat('d M Y') }}
                                        </span>
                                    </div>

                                    <p class="isi-text isi-clamp text-sm text-[#14231C] leading-relaxed mt-2.5 whitespace-pre-line">{{ $item->tanggapan_admin }}</p>
                                    <button type="button" class="toggle-isi hidden text-xs font-semibold text-[#2D6A4F] hover:underline mt-1.5">Baca selengkapnya</button>
                                </div>
                            </div>
                        @endif

                        {{-- FORM BALAS KOMENTAR (HANYA MUNCUL UNTUK ROLE ADMIN) --}}
                        @if ($isAdmin)
                            <div class="mt-4 ml-4 sm:ml-14 pt-3 border-t border-dashed border-[#E1DCC9]">
                                <details class="group" @if (! $item->tanggapan_admin) open @endif>
                                    <summary class="inline-flex items-center gap-2 text-xs font-semibold text-[#1B4332] hover:text-[#2D6A4F] cursor-pointer select-none">
                                        <i class="bi bi-reply-fill"></i>
                                        {{ $item->tanggapan_admin ? 'Edit Balasan Admin' : 'Balas Ulasan Ini (Admin)' }}
                                    </summary>

                                    <form action="{{ route('kritiksaran.balas', $item) }}" method="POST" class="mt-3 space-y-2.5">
                                        @csrf
                                        <textarea name="tanggapan_admin" rows="2" required
                                                  placeholder="Tulis tanggapan resmi UPTD Warungkondang..."
                                                  class="w-full rounded-xl border border-[#C9DEC9] bg-[#F4F8F5] focus:bg-white px-3.5 py-2.5 text-xs sm:text-sm text-[#14231C] focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">{{ $item->tanggapan_admin }}</textarea>
                                        <div class="flex justify-end">
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 bg-[#1B4332] hover:bg-[#153629] text-white text-xs font-semibold px-4 py-2 rounded-full transition">
                                                <i class="bi bi-check2-circle"></i>
                                                {{ $item->tanggapan_admin ? 'Simpan Perubahan Balasan' : 'Publikasikan Balasan' }}
                                            </button>
                                        </div>
                                    </form>
                                </details>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>

            <div id="filter-kosong" class="hidden bg-white border border-[#E1DCC9] rounded-3xl px-6 py-14 text-center">
                <i class="bi bi-search text-3xl text-[#5C6B62]"></i>
                <p class="font-semibold text-[#14231C] mt-3">Tidak ada ulasan yang cocok</p>
                <p class="text-sm text-[#5C6B62] mt-1">Coba pilih kategori lain atau hapus kata kunci pencarian.</p>
            </div>

            @if ($data instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="mt-8">{{ $data->links() }}</div>
            @endif
        @endif
    </section>

    <script>
        (function () {
            // Reveal animation
            var els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) {
                els.forEach(function (e) { e.classList.add('in'); });
            } else {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
                    });
                }, { threshold: 0.1 });
                els.forEach(function (e) { io.observe(e); });
            }

            // Star Rating Picker
            var starBtns = document.querySelectorAll('.star-btn');
            var ratingInput = document.getElementById('rating-input');
            var ratingLabel = document.getElementById('rating-label');
            var labelText = {
                1: '1 / 5 · Sangat Kurang',
                2: '2 / 5 · Kurang Puas',
                3: '3 / 5 · Cukup Baik',
                4: '4 / 5 · Puas',
                5: '5 / 5 · Sangat Puas'
            };

            function renderStars(val) {
                var nilai = parseInt(val || 5, 10);
                starBtns.forEach(function (btn) {
                    var s = parseInt(btn.dataset.star, 10);
                    var icon = btn.querySelector('i');
                    if (s <= nilai) {
                        btn.classList.add('text-[#C9A227]');
                        btn.classList.remove('text-[#D8D2B8]');
                        if (icon) { icon.className = 'bi bi-star-fill'; }
                    } else {
                        btn.classList.remove('text-[#C9A227]');
                        btn.classList.add('text-[#D8D2B8]');
                        if (icon) { icon.className = 'bi bi-star'; }
                    }
                });
                if (ratingLabel && labelText[nilai]) {
                    ratingLabel.textContent = labelText[nilai];
                }
            }

            if (ratingInput) {
                renderStars(ratingInput.value);
                starBtns.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        ratingInput.value = btn.dataset.star;
                        renderStars(btn.dataset.star);
                    });
                });
            }

            // Filter & Search
            var chips = document.querySelectorAll('.chip');
            var cards = document.querySelectorAll('.kritik-card');
            var kosong = document.getElementById('filter-kosong');
            var cari = document.getElementById('cari');
            var aktif = 'semua';

            function setChipStyle() {
                chips.forEach(function (c) {
                    var on = c.dataset.filter === aktif;
                    c.classList.toggle('bg-[#1B4332]', on);
                    c.classList.toggle('text-white', on);
                    c.classList.toggle('border-[#1B4332]', on);
                    c.classList.toggle('bg-[#FAF9F4]', !on);
                    c.classList.toggle('text-[#5C6B62]', !on);
                    c.classList.toggle('border-[#E1DCC9]', !on);
                });
            }

            function terapkan() {
                var kata = cari ? cari.value.trim().toLowerCase() : '';
                var tampil = 0;
                cards.forEach(function (card) {
                    var cocokKat = aktif === 'semua' || card.dataset.kategori === aktif;
                    var cocokKata = !kata || card.dataset.teks.indexOf(kata) !== -1;
                    var show = cocokKat && cocokKata;
                    card.classList.toggle('hidden', !show);
                    if (show) { tampil++; card.classList.add('in'); }
                });
                if (kosong) { kosong.classList.toggle('hidden', tampil !== 0); }
            }

            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    aktif = (chip.dataset.filter === aktif && aktif !== 'semua') ? 'semua' : chip.dataset.filter;
                    setChipStyle();
                    terapkan();
                });
            });
            if (cari) { cari.addEventListener('input', terapkan); }

            // Expand long text
            document.querySelectorAll('.isi-text').forEach(function (p) {
                var btn = p.parentElement.querySelector('.toggle-isi');
                if (!btn) { return; }
                if (p.scrollHeight > p.clientHeight + 1) { btn.classList.remove('hidden'); }
                btn.addEventListener('click', function () {
                    var terbuka = p.classList.toggle('isi-clamp');
                    btn.textContent = terbuka ? 'Baca selengkapnya' : 'Sembunyikan';
                });
            });
        })();
    </script>

@endsection