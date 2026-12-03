@extends('layouts.admin')

@section('title', 'Reset Password Akun Petani')

@section('content')

<x-tombol-kembali :href="route('admin.petani.index')" />

    <div class="flex items-center justify-between gap-3 flex-wrap mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-[#1B4332]">Reset Password Akun Petani</h1>
            <p class="text-sm text-[#5C6B62] mt-0.5">Tetapkan kata sandi baru untuk akun petani yang bersangkutan.</p>
        </div>

    </div>

    <div class="max-w-xl bg-white border border-[#E1DCC9] rounded-2xl overflow-hidden">
        {{-- Ringkasan Info Petani --}}
        <div class="px-6 py-4 bg-[#EAF2EC]/70 border-b border-[#E1DCC9] flex items-center justify-between gap-3 flex-wrap">
            <div>
                <p class="text-xs text-[#5C6B62]">Akun Petani</p>
                <p class="text-base font-semibold text-[#14231C]">{{ $petani->name }}</p>
                <p class="text-xs text-[#5C6B62]">{{ $petani->email }} {{ $petani->nik ? '• NIK: ' . $petani->nik : '' }}</p>
            </div>
            @if ($petani->aktif)
                <span class="text-xs px-2.5 py-1 rounded-full border bg-emerald-50 text-emerald-700 border-emerald-200">Aktif</span>
            @else
                <span class="text-xs px-2.5 py-1 rounded-full border bg-slate-100 text-slate-600 border-slate-200">Nonaktif</span>
            @endif
        </div>

        {{-- Form Reset Password --}}
        <form method="POST" action="{{ route('admin.petani.reset-password', $petani) }}" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="password" class="block text-xs font-semibold text-[#14231C] mb-1.5">Password Baru *</label>
                <input type="password" id="password" name="password" required minlength="8" autofocus
                       placeholder="Minimal 8 karakter"
                       class="w-full rounded-xl border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-[#14231C] mb-1.5">Konfirmasi Password Baru *</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                       placeholder="Ketik ulang password baru"
                       class="w-full rounded-xl border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
            </div>

            <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#E1DCC9]">
                <a href="{{ route('admin.petani.index') }}"
                   class="px-5 py-2.5 rounded-full border border-[#E1DCC9] text-xs font-semibold text-[#5C6B62] hover:bg-[#F5F3EC] transition">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-xs font-semibold transition">
                    <i class="bi bi-shield-lock"></i> Simpan Password Baru
                </button>
            </div>
        </form>
    </div>

@endsection