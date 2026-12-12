<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Admin') - UPTD Pertanian Warungkondang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
</head>
<body class="bg-[#F7F5EF] text-[#14231C] antialiased">

@php
    $user = auth()->user();

    $inisial = collect(explode(' ', trim($user->name)))->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

    // [label sidebar, label singkat (HP), ikon, ikon aktif, url, pola route aktif]
    $menu = [
        ['Dashboard', 'Dashboard', 'bi-grid-1x2', 'bi-grid-1x2-fill', route('admin.dashboard'), 'admin.dashboard'],
        ['Pengelolaan Surat', 'Surat', 'bi-file-earmark-text', 'bi-file-earmark-text-fill', route('admin.surat-pengajuan.index'), 'admin.surat-*'],
        ['Kelompok Tani', 'Poktan', 'bi-diagram-3', 'bi-diagram-3-fill', route('admin.poktan.index'), 'admin.poktan.*'],
    //['Kritik & Saran', 'Saran', 'bi-chat-square-text', 'bi-chat-square-text-fill', route('admin.kritiksaran.index'), 'admin.kritiksaran.*'],
        ['Akun Petani', 'Petani', 'bi-people', 'bi-people-fill', route('admin.petani.index'), 'admin.petani.*'],
    ];
@endphp

{{-- ================= TOPBAR MOBILE  ================= --}}
<header class="lg:hidden sticky top-0 z-30 bg-[#1B4332] text-white border-b border-white/10">
    <div class="flex items-center justify-between px-4 h-16">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5" aria-label="Dashboard Admin">
            
            {{-- Logo dan nama --}}
            <div class="h-20 shrink-0 flex items-center px-6 border-b border-white/15">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0" aria-label="Dashboard">
                    <img src="{{ asset('storage/logo/logo_uptd.png') }}"
                        alt="Logo UPTD Pertanian Warungkondang"
                        class="h-10 w-10 object-contain shrink-0">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white leading-tight truncate">UPTD Pertanian</p>
                        <p class="text-xs text-[#E9C85A] truncate">Warungkondang</p>
                    </div>
                </a>
            </div>
        </a>

        <div class="relative">
            <button type="button" id="akun-btn" aria-label="Menu lainnya" aria-expanded="false" aria-controls="akun-menu"
                    class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/15 border border-white/15 rounded-full pl-1.5 pr-3 py-1 transition">
                <span class="w-8 h-8 rounded-full bg-[#14231C] text-white flex items-center justify-center text-xs font-semibold ring-2 ring-[#C9A227]">
                    {{ $inisial }}
                </span>
                <span class="text-xs font-medium text-white">Lainnya</span>
                <i class="bi bi-chevron-down text-[10px] text-[#E9C85A]"></i>
            </button>

            <div id="akun-menu" class="hidden absolute right-0 top-13 w-64 bg-white border border-[#E1DCC9] rounded-2xl shadow-xl shadow-black/20 overflow-hidden text-[#14231C]">
                <div class="px-4 py-3.5 bg-[#1B4332] text-white select-none">
                    <p class="text-sm font-semibold truncate">{{ $user->name }}</p>
                    <p class="text-xs text-[#E9C85A] truncate">Administrator</p>
                </div>

                <div class="p-2 space-y-0.5">
                    <p class="px-3 pt-1.5 pb-1 text-[10px] font-semibold uppercase tracking-wider text-[#8C9086]">Lainnya</p>

                    <a href="{{ route('admin.profil') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.profil*') ? 'bg-[#EAF2EC] text-[#1B4332] font-semibold' : 'text-[#5C6B62] hover:bg-[#F7F5EF] hover:text-[#1B4332]' }}">
                        <i class="bi bi-person-circle text-base text-[#2D6A4F]"></i> Profil Admin
                    </a>

                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-[#5C6B62] hover:bg-[#F7F5EF] hover:text-[#1B4332] transition">
                        <i class="bi bi-box-arrow-up-right text-base text-[#2D6A4F]"></i> Lihat Website
                    </a>

                    <div class="my-1 border-t border-[#E1DCC9]"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                            <i class="bi bi-box-arrow-right text-base"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ================= SIDEBAR  ================= --}}
<aside class="hidden lg:flex fixed inset-y-0 left-0 z-40 w-72 bg-[#1B4332] text-white flex-col">

    {{-- Logo dan nama --}}
    <div class="h-20 shrink-0 flex items-center px-6 border-b border-white/15">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0" aria-label="Dashboard">
            <img src="{{ asset('storage/logo/logo_uptd.png') }}"
                alt="Logo UPTD Pertanian Warungkondang"
                class="h-10 w-10 object-contain shrink-0">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-white leading-tight truncate">UPTD Pertanian</p>
                <p class="text-xs text-[#E9C85A] truncate">Warungkondang</p>
            </div>
        </a>
    </div>

    {{-- Navigasi --}}
    <nav class="flex-1 overflow-y-auto px-5 py-6" aria-label="Menu utama">
        <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-widest text-white/40">Menu Utama</p>
        <ul class="space-y-1">
            @foreach ($menu as [$label, $singkat, $icon, $iconAktif, $url, $pola])
                @php $aktif = request()->routeIs($pola); @endphp
                <li>
                    <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif
                       class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm font-medium transition
                              {{ $aktif ? 'bg-white/15 text-white shadow-md shadow-black/15' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        <i class="bi {{ $aktif ? $iconAktif : $icon }} text-lg {{ $aktif ? 'text-[#E9C85A]' : 'text-white/60 group-hover:text-[#E9C85A]' }}"></i>
                        <span>{{ $label }}</span>
                        @if ($aktif)
                            <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#E9C85A]"></span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        <p class="px-3 mt-7 mb-2 text-[11px] font-semibold uppercase tracking-widest text-white/40">Lainnya</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('admin.profil') }}"
                    class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.profil*') ? 'bg-white/15 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        <i class="bi bi-person-circle text-lg {{ request()->routeIs('admin.profil*') ? 'text-[#E9C85A]' : 'text-white/60 group-hover:text-[#E9C85A]' }}"></i>
                        <span>Profil Admin</span>
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}"
                   class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm font-medium text-white/75 hover:bg-white/10 hover:text-white transition">
                    <i class="bi bi-box-arrow-up-right text-lg text-white/60 group-hover:text-[#E9C85A]"></i>
                    <span>Lihat Website</span>
                </a>
            </li>
        </ul>
    </nav>

    {{-- Tombol Keluar Bawah --}}
    <div class="shrink-0 p-5 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-semibold text-red-200 bg-red-500/15 hover:bg-red-500/25 border border-red-400/20 transition">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
</aside>

{{-- ================= KONTEN UTAMA ================= --}}
<div class="lg:pl-72 min-h-screen flex flex-col">

    {{-- Topbar Desktop --}}
    <header class="hidden lg:flex items-center justify-between h-20 px-10 border-b border-[#E1DCC9] bg-white/95 backdrop-blur sticky top-0 z-20">
        <div>
            <p class="text-xs text-[#5C6B62]">Panel Administrasi</p>
            <h2 class="font-semibold text-[#1B4332]">UPTD Pertanian Warungkondang</h2>
        </div>

        {{-- Profil Admin Statis di Kanan (Tidak Bisa Diklik) --}}
        <div class="flex items-center gap-3 select-none pointer-events-none">
            <div class="text-right">
                <p class="text-sm font-semibold text-[#14231C]">{{ $user->name }}</p>
                <p class="text-xs text-[#5C6B62]">Administrator</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#1B4332] text-white flex items-center justify-center text-sm font-semibold ring-2 ring-[#C9A227]">
                {{ $inisial }}
            </div>
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-10 py-8">
        @foreach (['status', 'success'] as $kunci)
            @if (session($kunci))
                <div class="mb-6 flex items-start gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 text-sm">
                    <i class="bi bi-check-circle-fill mt-0.5"></i>
                    <span>{{ session($kunci) }}</span>
                </div>
            @endif
        @endforeach

        @if (session('error'))
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-red-50 border border-red-200 text-red-800 px-4 py-3.5 text-sm">
                <i class="bi bi-exclamation-triangle-fill mt-0.5"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- pb-28 di HP supaya tidak tertutup tab bar bawah --}}
    <footer class="px-4 sm:px-6 lg:px-10 pt-6 pb-28 lg:pb-6 border-t border-[#E1DCC9] flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#5C6B62]">
        <p>&copy; {{ date('Y') }} UPTD Pelayanan Pertanian Warungkondang, Kabupaten Cianjur</p>
        <p>Sistem Informasi Pelayanan UPTD · Panel Administrator</p>
    </footer>
</div>

{{-- ================= TAB BAR BAWAH (HP - TEMA GELAP ADMIN) ================= --}}
<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-[#1B4332] text-white border-t border-white/10 pb-[env(safe-area-inset-bottom)]" aria-label="Menu utama">
    <ul class="grid grid-cols-5 max-w-lg mx-auto">
        @foreach ($menu as [$label, $singkat, $icon, $iconAktif, $url, $pola])
            @php $aktif = request()->routeIs($pola); @endphp
            <li>
                <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif
                   class="flex flex-col items-center gap-1 pt-2.5 pb-2 text-[11px] font-medium transition
                          {{ $aktif ? 'text-[#E9C85A]' : 'text-white/70 hover:text-white' }}">
                    <span class="w-14 h-8 rounded-full flex items-center justify-center transition
                                 {{ $aktif ? 'bg-white/15 text-[#E9C85A]' : '' }}">
                        <i class="bi {{ $aktif ? $iconAktif : $icon }} text-xl"></i>
                    </span>
                    <span class="{{ $aktif ? 'font-semibold' : '' }}">{{ $singkat }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>

@include('layouts.partials.konfirmasi')

<script>
    (function () {
        const btn = document.getElementById('akun-btn');
        const menu = document.getElementById('akun-menu');
        if (!btn) return;

        function tutup() { menu.classList.add('hidden'); btn.setAttribute('aria-expanded', 'false'); }
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const buka = menu.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
        document.addEventListener('click', (e) => { if (!menu.contains(e.target)) tutup(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutup(); });
    })();
</script>

</body>
</html>