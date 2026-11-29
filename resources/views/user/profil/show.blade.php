@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')

    @php
        $inisial = collect(explode(' ', trim($user->name)))->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

        $konsumenLabel = $user->konsumen_pengguna
            ? (\App\Http\Controllers\Auth\RegisteredUserController::KONSUMEN[$user->konsumen_pengguna] ?? $user->konsumen_pengguna)
            : null;
    @endphp

    <div class="flex items-center justify-between gap-3 flex-wrap mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-[#1B4332]">Profil Saya</h1>
            <p class="text-sm text-[#5C6B62] mt-0.5">Data identitas petani dan keanggotaan kelompok tani.</p>
        </div>

        <a href="{{ route('user.profil.edit') }}"
           class="inline-flex items-center gap-2 bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition shrink-0">
            <i class="bi bi-pencil-square"></i>
            <span>Edit Profil</span>
        </a>
    </div>

    <div class="bg-white border border-[#E1DCC9] rounded-2xl overflow-hidden shadow-xs">
        {{-- Header Identitas --}}
        <div class="flex items-center gap-4 px-5 sm:px-6 py-6 border-b border-[#E1DCC9] bg-[#EAF2EC]/70">
            <span class="w-16 h-16 rounded-full bg-[#1B4332] text-white flex items-center justify-center text-xl font-bold ring-2 ring-[#C9A227] shrink-0">
                {{ $inisial }}
            </span>

            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-lg font-semibold text-[#14231C] truncate">{{ $user->name }}</h2>
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#1B4332] bg-white border border-[#C6DFCE] px-2.5 py-0.5 rounded-full">
                        <i class="bi bi-patch-check-fill text-[#2D6A4F]"></i> Petani Terdaftar
                    </span>
                </div>
                <p class="text-sm text-[#5C6B62] truncate mt-0.5">{{ $user->email }}</p>
            </div>
        </div>

        {{-- Detail Data (Responsif: bertumpuk rapi di HP, sejajar di layar lebar) --}}
        <dl class="divide-y divide-[#E1DCC9]">
            <div class="flex items-start sm:items-center gap-3.5 px-5 sm:px-6 py-4">
                <span class="w-9 h-9 rounded-xl bg-[#F5F3EC] text-[#2D6A4F] flex items-center justify-center shrink-0">
                    <i class="bi bi-person-vcard text-base"></i>
                </span>
                <div class="flex-1 min-w-0 sm:flex sm:items-center sm:justify-between gap-4">
                    <dt class="text-xs sm:text-sm text-[#5C6B62] sm:w-44 shrink-0">NIK</dt>
                    <dd class="text-sm font-semibold text-[#14231C] mt-0.5 sm:mt-0 sm:text-right break-all">{{ $user->nik ?: '—' }}</dd>
                </div>
            </div>

            <div class="flex items-start sm:items-center gap-3.5 px-5 sm:px-6 py-4">
                <span class="w-9 h-9 rounded-xl bg-[#F5F3EC] text-[#2D6A4F] flex items-center justify-center shrink-0">
                    <i class="bi bi-telephone text-base"></i>
                </span>
                <div class="flex-1 min-w-0 sm:flex sm:items-center sm:justify-between gap-4">
                    <dt class="text-xs sm:text-sm text-[#5C6B62] sm:w-44 shrink-0">No. HP / WhatsApp</dt>
                    <dd class="text-sm font-semibold text-[#14231C] mt-0.5 sm:mt-0 sm:text-right">{{ $user->no_hp ?: '—' }}</dd>
                </div>
            </div>

            <div class="flex items-start sm:items-center gap-3.5 px-5 sm:px-6 py-4">
                <span class="w-9 h-9 rounded-xl bg-[#F5F3EC] text-[#2D6A4F] flex items-center justify-center shrink-0">
                    <i class="bi bi-geo-alt text-base"></i>
                </span>
                <div class="flex-1 min-w-0 sm:flex sm:items-center sm:justify-between gap-4">
                    <dt class="text-xs sm:text-sm text-[#5C6B62] sm:w-44 shrink-0">Alamat</dt>
                    <dd class="text-sm font-medium text-[#14231C] mt-0.5 sm:mt-0 sm:text-right leading-relaxed">{{ $user->alamat ?: '—' }}</dd>
                </div>
            </div>

            <div class="flex items-start sm:items-center gap-3.5 px-5 sm:px-6 py-4">
                <span class="w-9 h-9 rounded-xl bg-[#F5F3EC] text-[#2D6A4F] flex items-center justify-center shrink-0">
                    <i class="bi bi-people text-base"></i>
                </span>
                <div class="flex-1 min-w-0 sm:flex sm:items-center sm:justify-between gap-4">
                    <dt class="text-xs sm:text-sm text-[#5C6B62] sm:w-44 shrink-0">Kelompok Tani</dt>
                    <dd class="text-sm font-semibold text-[#1B4332] mt-0.5 sm:mt-0 sm:text-right">{{ $user->poktan->nama_kelompok ?? '—' }}</dd>
                </div>
            </div>

            <div class="flex items-start sm:items-center gap-3.5 px-5 sm:px-6 py-4">
                <span class="w-9 h-9 rounded-xl bg-[#F5F3EC] text-[#2D6A4F] flex items-center justify-center shrink-0">
                    <i class="bi bi-tag text-base"></i>
                </span>
                <div class="flex-1 min-w-0 sm:flex sm:items-center sm:justify-between gap-4">
                    <dt class="text-xs sm:text-sm text-[#5C6B62] sm:w-44 shrink-0">Konsumen Pengguna</dt>
                    <dd class="text-sm font-medium text-[#14231C] mt-0.5 sm:mt-0 sm:text-right">{{ $konsumenLabel ?: '—' }}</dd>
                </div>
            </div>

            <div class="flex items-start sm:items-center gap-3.5 px-5 sm:px-6 py-4">
                <span class="w-9 h-9 rounded-xl bg-[#F5F3EC] text-[#2D6A4F] flex items-center justify-center shrink-0">
                    <i class="bi bi-briefcase text-base"></i>
                </span>
                <div class="flex-1 min-w-0 sm:flex sm:items-center sm:justify-between gap-4">
                    <dt class="text-xs sm:text-sm text-[#5C6B62] sm:w-44 shrink-0">Jenis Usaha</dt>
                    <dd class="text-sm font-medium text-[#14231C] mt-0.5 sm:mt-0 sm:text-right">{{ $user->jenis_usaha ?: '—' }}</dd>
                </div>
            </div>

            @if ($user->nama_kapal)
                <div class="flex items-start sm:items-center gap-3.5 px-5 sm:px-6 py-4">
                    <span class="w-9 h-9 rounded-xl bg-[#F5F3EC] text-[#2D6A4F] flex items-center justify-center shrink-0">
                        <i class="bi bi-tsunami text-base"></i>
                    </span>
                    <div class="flex-1 min-w-0 sm:flex sm:items-center sm:justify-between gap-4">
                        <dt class="text-xs sm:text-sm text-[#5C6B62] sm:w-44 shrink-0">Nama Kapal</dt>
                        <dd class="text-sm font-medium text-[#14231C] mt-0.5 sm:mt-0 sm:text-right">{{ $user->nama_kapal }}</dd>
                    </div>
                </div>
            @endif

            <div class="flex items-start sm:items-center gap-3.5 px-5 sm:px-6 py-4">
                <span class="w-9 h-9 rounded-xl bg-[#F5F3EC] text-[#2D6A4F] flex items-center justify-center shrink-0">
                    <i class="bi bi-calendar-check text-base"></i>
                </span>
                <div class="flex-1 min-w-0 sm:flex sm:items-center sm:justify-between gap-4">
                    <dt class="text-xs sm:text-sm text-[#5C6B62] sm:w-44 shrink-0">Bergabung</dt>
                    <dd class="text-sm font-medium text-[#14231C] mt-0.5 sm:mt-0 sm:text-right">{{ $user->created_at->translatedFormat('d F Y') }}</dd>
                </div>
            </div>
        </dl>
    </div>

    {{-- ================= AKSI KHUSUS MODE HP ================= --}}
    <div class="lg:hidden mt-6 space-y-2.5">
        <a href="{{ route('home') }}"
           class="w-full flex items-center justify-center gap-2 px-4 py-3.5 rounded-2xl text-sm font-semibold text-[#1B4332] bg-white border border-[#E1DCC9] hover:border-[#2D6A4F] transition">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>Lihat Website Utama</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3.5 rounded-2xl text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 transition">
                <i class="bi bi-box-arrow-right text-base"></i>
                <span>Keluar dari Akun</span>
            </button>
        </form>
    </div>

@endsection