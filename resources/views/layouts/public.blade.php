<!DOCTYPE html>
<html lang="id" class="overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UPTD Pertanian Warungkondang')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-[#F5F3EC] text-[#14231C] overflow-x-hidden">

    @php
        $tujuanAkun = null;
        $inisial = 'U';
        if (auth()->check()) {
            $u = auth()->user();
            $role = $u->role;
            $tujuanAkun = match (true) {
                $role === 'admin' => route('admin.dashboard'),
                $role === 'ketua' && Route::has('ketua.dashboard') => route('ketua.dashboard'),
                $role === 'kepala' && Route::has('kepala.dashboard') => route('kepala.dashboard'),
                Route::has('profile.edit') => route('profile.edit'),
                default => route('user.dashboard'),
            };
            $kata = preg_split('/\s+/', trim($u->name));
            $inisial = strtoupper(mb_substr($kata[0] ?? 'U', 0, 1) . mb_substr($kata[1] ?? '', 0, 1));
        }
    @endphp

    <header class="border-b border-[#E1DCC9] bg-[#F5F3EC] sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="flex items-center shrink-0" aria-label="UPTD Pertanian Warungkondang - Beranda">
                <img src="{{ asset('storage/logo/logo_uptd.png') }}"
                     alt="Logo UPTD Pertanian Warungkondang"
                     class="h-10 md:h-12 w-auto object-contain">
            </a>

            {{-- Nav desktop --}}
            <nav class="hidden md:flex items-center gap-6 text-sm">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('tentang') }}">Tentang Kami</a>

                <div class="relative group">
                    <span class="cursor-pointer">Informasi Publik ▾</span>
                    <div class="absolute hidden group-hover:block bg-white border border-[#E1DCC9] rounded-lg p-2 min-w-[170px] shadow">
                        <a href="{{ route('infopublik.pelayanan') }}" class="block px-3 py-2 rounded hover:bg-[#F5F3EC]">Pelayanan</a>
                        <a href="{{ route('infopublik.stokkuota') }}" class="block px-3 py-2 rounded hover:bg-[#F5F3EC]">Stok & Kuota</a>
                        <a href="{{ route('infopublik.informasi') }}" class="block px-3 py-2 rounded hover:bg-[#F5F3EC]">Informasi</a>
                        <a href="{{ route('infopublik.edukasi') }}" class="block px-3 py-2 rounded hover:bg-[#F5F3EC]">Edukasi</a>
                        <a href="{{ route('faq') }}" class="block px-3 py-2 rounded hover:bg-[#F5F3EC]">FAQ</a>
                    </div>
                </div>

                <div class="relative group">
                    <span class="cursor-pointer">Galeri ▾</span>
                    <div class="absolute hidden group-hover:block bg-white border border-[#E1DCC9] rounded-lg p-2 min-w-[140px] shadow">
                        <a href="{{ route('galeri.foto') }}" class="block px-3 py-2 rounded hover:bg-[#F5F3EC]">Foto</a>
                        <a href="{{ route('galeri.video') }}" class="block px-3 py-2 rounded hover:bg-[#F5F3EC]">Video</a>
                    </div>
                </div>

                <a href="{{ route('kritiksaran.publik') }}">Kritik & Saran</a>
                <a href="{{ route('hubungi') }}">Hubungi Kami</a>
            </nav>

            {{-- Kanan: akun (desktop) + tombol hamburger (mobile) --}}
            <div class="flex items-center gap-3">
                <div class="hidden md:block">
                    @auth
                        <a href="{{ $tujuanAkun }}"
                           title="Buka Profil & Dashboard ({{ auth()->user()->name }})"
                           aria-label="Profil {{ auth()->user()->name }}"
                           class="w-10 h-10 rounded-full bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold flex items-center justify-center ring-2 ring-[#E1DCC9] hover:ring-[#2D6A4F] transition shadow-xs">
                            @if (!empty(auth()->user()->foto))
                                <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="{{ auth()->user()->name }}" class="w-full h-full rounded-full object-cover">
                            @else
                                {{ $inisial }}
                            @endif
                        </a>
                    @else
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" class="border border-[#1B4332] text-[#1B4332] hover:bg-[#EAF2EC] text-sm font-medium px-4 py-2 rounded-full transition">Masuk</a>
                            <a href="{{ route('register') }}" class="bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-4 py-2 rounded-full transition">Daftar</a>
                        </div>
                    @endauth
                </div>

                {{-- Tombol hamburger — cuma muncul di mobile --}}
                <button id="navToggle" aria-label="Buka menu" class="md:hidden w-10 h-10 flex items-center justify-center rounded-lg border border-[#E1DCC9] text-[#1B4332] text-xl">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>

        {{-- Panel menu mobile --}}
        <div id="navMobile" class="hidden md:hidden border-t border-[#E1DCC9] bg-[#F5F3EC]">
            <div class="px-6 py-4 space-y-1 text-sm">
                <a href="{{ route('home') }}" class="block py-2">Beranda</a>
                <a href="{{ route('tentang') }}" class="block py-2">Tentang Kami</a>

                <p class="pt-3 pb-1 text-xs font-semibold text-[#8C9086] uppercase">Informasi Publik</p>
                <a href="{{ route('infopublik.pelayanan') }}" class="block py-2 pl-3">Pelayanan</a>
                <a href="{{ route('infopublik.stokkuota') }}" class="block py-2 pl-3">Stok & Kuota</a>
                <a href="{{ route('infopublik.informasi') }}" class="block py-2 pl-3">Informasi</a>
                <a href="{{ route('infopublik.edukasi') }}" class="block py-2 pl-3">Edukasi</a>
                <a href="{{ route('faq') }}" class="block py-2 pl-3">FAQ</a>

                <p class="pt-3 pb-1 text-xs font-semibold text-[#8C9086] uppercase">Galeri</p>
                <a href="{{ route('galeri.foto') }}" class="block py-2 pl-3">Foto</a>
                <a href="{{ route('galeri.video') }}" class="block py-2 pl-3">Video</a>

                <a href="{{ route('kritiksaran.publik') }}" class="block py-2 pt-3 border-t border-[#E1DCC9] mt-2">Kritik & Saran</a>
                <a href="{{ route('hubungi') }}" class="block py-2">Hubungi Kami</a>

                <div class="pt-3 border-t border-[#E1DCC9] mt-2">
                    @auth
                        <a href="{{ $tujuanAkun }}" class="flex items-center gap-3 py-2">
                            <span class="w-9 h-9 rounded-full bg-[#1B4332] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                @if (!empty(auth()->user()->foto))
                                    <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="{{ auth()->user()->name }}" class="w-full h-full rounded-full object-cover">
                                @else
                                    {{ $inisial }}
                                @endif
                            </span>
                            <div class="min-w-0">
                                <p class="font-semibold text-[#1B4332] truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-[#5C6B62]">Buka Profil & Dashboard</p>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center border border-[#1B4332] text-[#1B4332] text-sm font-medium px-4 py-2 rounded-full">Masuk</a>
                        <a href="{{ route('register') }}" class="block w-full text-center bg-[#1B4332] text-white text-sm font-semibold px-4 py-2 rounded-full mt-2">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <script>
        const navToggle = document.getElementById('navToggle');
        const navMobile = document.getElementById('navMobile');
        navToggle.addEventListener('click', () => {
            navMobile.classList.toggle('hidden');
            const icon = navToggle.querySelector('i');
            icon.classList.toggle('bi-list');
            icon.classList.toggle('bi-x-lg');
        });
    </script>

</body>
</html>