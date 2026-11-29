@extends('layouts.ketua')

@section('title', 'Profil Pejabat')

@section('content')

    @php
        $inisial = collect(explode(' ', trim($user->name)))->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

        $jabatan = $user->role === 'kepala' ? 'Kepala UPTD Pelayanan Pertanian' : 'Sub Bag Tata Usaha (Ketua)';
    @endphp

    <div class="flex items-center justify-between gap-3 flex-wrap mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-[#1B4332]">Profil Pejabat</h1>
            <p class="text-sm text-[#5C6B62] mt-0.5">Informasi akun penandatangan surat rekomendasi & SK UPTD.</p>
        </div>

        <a href="{{ route('ketua.profil.edit') }}"
           class="inline-flex items-center gap-2 bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition">
            <i class="bi bi-pencil-square"></i> Edit Profil & Password
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kartu Identitas Utama --}}
        <div class="bg-white border border-[#E1DCC9] rounded-2xl p-6 flex flex-col items-center text-center">
            <div class="w-20 h-20 rounded-full bg-[#1B4332] text-white flex items-center justify-center text-2xl font-bold ring-4 ring-[#C9A227]/40">
                {{ $inisial }}
            </div>

            <h2 class="text-lg font-semibold text-[#14231C] mt-4">{{ $user->name }}</h2>
            <p class="text-xs text-[#5C6B62] mt-0.5">{{ $user->email }}</p>

            <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B4332] bg-[#EAF2EC] border border-[#C6DFCE] px-3.5 py-1 rounded-full">
                <i class="bi bi-pen-fill text-[#2D6A4F]"></i> {{ $jabatan }}
            </span>

            <div class="w-full border-t border-[#E1DCC9] mt-6 pt-4 text-left space-y-2.5 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[#5C6B62]">Status Akun</span>
                    <span class="font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">Aktif</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#5C6B62]">Terdaftar Sejak</span>
                    <span class="font-medium text-[#14231C]">{{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Detail Informasi Akun --}}
        <div class="lg:col-span-2 bg-white border border-[#E1DCC9] rounded-2xl p-6 space-y-6">
            <div>
                <h3 class="font-semibold text-[#1B4332] text-base">Detail Akun Pejabat</h3>
                <p class="text-xs text-[#5C6B62] mt-0.5">Data identitas yang digunakan untuk pengesahan dokumen UPTD.</p>
            </div>

            <dl class="divide-y divide-[#E1DCC9] text-sm">
                <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-[#5C6B62] font-medium">Nama & Gelar</dt>
                    <dd class="mt-1 sm:mt-0 sm:col-span-2 font-semibold text-[#14231C]">{{ $user->name }}</dd>
                </div>
                <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-[#5C6B62] font-medium">Jabatan Sistem</dt>
                    <dd class="mt-1 sm:mt-0 sm:col-span-2 text-[#14231C]">{{ $jabatan }}</dd>
                </div>
                <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-[#5C6B62] font-medium">Alamat Email</dt>
                    <dd class="mt-1 sm:mt-0 sm:col-span-2 text-[#14231C]">{{ $user->email }}</dd>
                </div>
                <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-[#5C6B62] font-medium">Nomor HP / WhatsApp</dt>
                    <dd class="mt-1 sm:mt-0 sm:col-span-2 text-[#14231C]">{{ $user->no_hp ?? '-' }}</dd>
                </div>
                <div class="py-3.5 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-[#5C6B62] font-medium">Keamanan Password</dt>
                    <dd class="mt-1 sm:mt-0 sm:col-span-2 flex items-center justify-between gap-3 flex-wrap">
                        <span class="text-[#5C6B62]">••••••••••••</span>
                        <a href="{{ route('ketua.profil.edit') }}#ubah-password" class="text-xs font-semibold text-[#2D6A4F] hover:underline">
                            Ganti Password &rarr;
                        </a>
                    </dd>
                </div>
            </dl>
        </div>
    </div>

@endsection