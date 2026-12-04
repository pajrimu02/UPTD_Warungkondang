@extends('layouts.admin')

@section('title', 'Edit Profil Administrator')

@section('content')
 
    <x-tombol-kembali :href="route('admin.profil')" />

    <div class="flex items-center justify-between gap-3 flex-wrap mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-[#1B4332]">Edit Profil Administrator</h1>
            <p class="text-sm text-[#5C6B62] mt-0.5">Perbarui identitas akun dan keamanan password panel admin UPTD.</p>
        </div>

        <a href="{{ route('admin.profil') }}"
           class="inline-flex items-center gap-1.5 border border-[#E1DCC9] bg-white hover:border-[#2D6A4F] text-[#1B4332] text-xs font-semibold px-4 py-2 rounded-full transition">
            <i class="bi bi-arrow-left"></i> Kembali ke Profil
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Informasi Akun --}}
        <div class="bg-white border border-[#E1DCC9] rounded-2xl p-6">
            <h2 class="font-semibold text-[#1B4332] mb-1">Informasi Akun</h2>
            <p class="text-xs text-[#5C6B62] mb-5">Perbarui nama petugas atau alamat email login admin.</p>

            <form method="POST" action="{{ route('admin.profil.update') }}" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-[#14231C] mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                    @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#14231C] mb-1">Email Login *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                    @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#14231C] mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp ?? '') }}" placeholder="08xx-xxxx-xxxx"
                           class="w-full rounded-xl border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                    @error('no_hp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="inline-flex items-center gap-2 bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-6 py-2.5 rounded-full transition">
                        <i class="bi bi-check2-circle"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Ubah Password --}}
        <div id="ubah-password" class="bg-white border border-[#E1DCC9] rounded-2xl p-6 h-fit">
            <h2 class="font-semibold text-[#1B4332] mb-1">Ubah Password</h2>
            <p class="text-xs text-[#5C6B62] mb-5">Gunakan minimal 8 karakter untuk menjaga keamanan akses admin.</p>

            <form method="POST" action="{{ route('admin.profil.password') }}" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-[#14231C] mb-1">Password Saat Ini *</label>
                    <input type="password" name="current_password" required
                           class="w-full rounded-xl border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                    @error('current_password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#14231C] mb-1">Password Baru *</label>
                    <input type="password" name="password" required
                           class="w-full rounded-xl border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                    @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#14231C] mb-1">Konfirmasi Password Baru *</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full rounded-xl border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:border-[#2D6A4F] focus:ring-[#2D6A4F]">
                </div>

                <div class="pt-2">
                    <button type="submit" class="inline-flex items-center gap-2 bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-6 py-2.5 rounded-full transition">
                        <i class="bi bi-shield-lock"></i> Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection