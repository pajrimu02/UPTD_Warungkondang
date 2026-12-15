@extends('layouts.user')

@section('title', 'Edit Profil')

@section('content')

    <a href="{{ route('user.profil') }}" class="inline-flex items-center gap-1.5 text-sm text-[#5C6B62] hover:text-[#1B4332] mb-4">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
    </a>

    <h1 class="text-2xl font-semibold text-[#1B4332] mb-6">Edit Profil</h1>

    @php
        $input = 'block w-full rounded-lg border border-[#B9B39A] bg-white px-3.5 py-2.5 text-sm text-[#14231C] placeholder:text-[#A3A794] shadow-sm outline-none transition focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/25';
        $label = 'block text-sm font-medium text-[#26332B] mb-1.5';
    @endphp

    <form method="POST" action="{{ route('user.profil.update') }}"
          x-data="{ konsumen: '{{ old('konsumen_pengguna', $user->konsumen_pengguna) }}' }"
          data-judul="Simpan Perubahan Profil?"
          data-konfirmasi="Pastikan data diri, NIK, dan kontak Anda sudah benar karena digunakan sebagai acuan pengajuan surat rekomendasi."
          data-tombol="Ya, Simpan Profil" data-tipe="normal"
          class="bg-white border border-[#E1DCC9] rounded-2xl p-6 space-y-8">
        @csrf
        @method('PUT')

        <div>
            <p class="flex items-center gap-2 text-sm font-semibold text-[#1B4332] mb-4">
                <i class="bi bi-person-vcard"></i>
                <span>Data Diri</span>
            </p>

            <div class="space-y-4">
                <div>
                    <label class="{{ $label }}">Nama Lengkap *</label>
                    <input type="text" name="name" required maxlength="100" value="{{ old('name', $user->name) }}" placeholder="Nama sesuai KTP" class="{{ $input }}">
                    @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">Email *</label>
                    <input type="email" name="email" required maxlength="100" value="{{ old('email', $user->email) }}" placeholder="nama@email.com" class="{{ $input }}">
                    @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="{{ $label }}">NIK</label>
                        <input type="text" name="nik" maxlength="16" pattern="\d{16}" title="NIK harus 16 digit angka" inputmode="numeric"
                               value="{{ old('nik', $user->nik) }}" placeholder="16 digit angka" class="{{ $input }}">
                        @error('nik') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="{{ $label }}">No. HP</label>
                        <input type="text" name="no_hp" maxlength="15" inputmode="tel"
                               value="{{ old('no_hp', $user->no_hp) }}" placeholder="081234567890" class="{{ $input }}">
                        @error('no_hp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="{{ $label }}">Alamat</label>
                    <textarea name="alamat" rows="3" maxlength="500" placeholder="Alamat lengkap" class="{{ $input }}">{{ old('alamat', $user->alamat) }}</textarea>
                    @error('alamat') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <hr class="border-[#E1DCC9]">

        <div>
            <p class="flex items-center gap-2 text-sm font-semibold text-[#1B4332] mb-4">
                <i class="bi bi-briefcase"></i>
                <span>Data Usaha & Kelembagaan</span>
            </p>

            <div class="space-y-4">
                <div>
                    <label class="{{ $label }}">Keanggotaan Kelompok Tani (Poktan)</label>
                    @if ($poktanAktif)
                        <div class="rounded-xl bg-[#EAF2EC] border border-[#C9DEC9] px-4 py-3 text-sm text-[#1B4332] flex items-center justify-between gap-2 flex-wrap">
                            <span><i class="bi bi-people-fill mr-1.5"></i> Terdaftar di <strong>{{ $poktanAktif->nama_kelompok }}</strong> ({{ $poktanAktif->desa?->nama ?? '-' }})</span>
                            <a href="{{ route('user.poktan') }}" class="text-xs font-semibold underline hover:text-[#2D6A4F]">Lihat Poktan</a>
                        </div>
                    @else
                        <div class="rounded-xl bg-[#F5F3EC] border border-[#E1DCC9] px-4 py-3 text-sm text-[#5C6B62] flex items-center justify-between gap-2 flex-wrap">
                            <span>Belum tergabung dalam Kelompok Tani yang disetujui.</span>
                            <a href="{{ route('user.poktan') }}" class="text-xs font-semibold text-[#1B4332] underline hover:text-[#2D6A4F]">Ajukan / Gabung Poktan</a>
                        </div>
                    @endif
                </div>

                <div>
                    <label class="{{ $label }}">Konsumen Pengguna</label>
                    <select name="konsumen_pengguna" x-model="konsumen" class="{{ $input }}">
                        <option value="">-- Pilih --</option>
                        @foreach ($konsumen as $key => $text)
                            <option value="{{ $key }}" @selected(old('konsumen_pengguna', $user->konsumen_pengguna) === $key)>{{ $text }}</option>
                        @endforeach
                    </select>
                    @error('konsumen_pengguna') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">Jenis Usaha</label>
                    <input type="text" name="jenis_usaha" maxlength="100" value="{{ old('jenis_usaha', $user->jenis_usaha) }}" placeholder="Contoh: Budidaya padi" class="{{ $input }}">
                    @error('jenis_usaha') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div x-show="['usaha_perikanan','transportasi_motor_tempel'].includes(konsumen)" x-cloak>
                    <label class="{{ $label }}">Nama Kapal</label>
                    <input type="text" name="nama_kapal" maxlength="100" value="{{ old('nama_kapal', $user->nama_kapal) }}" placeholder="Nama kapal" class="{{ $input }}">
                    @error('nama_kapal') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <hr class="border-[#E1DCC9]">

        <div>
            <p class="flex items-center gap-2 text-sm font-semibold text-[#1B4332] mb-1">
                <i class="bi bi-shield-lock"></i>
                <span>Ganti Password</span>
            </p>
            <p class="text-sm text-[#5C6B62] mb-4">Kosongkan kalau tidak ingin mengganti password.</p>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="{{ $label }}">Password Baru</label>
                    <input type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="{{ $input }}">
                    @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="{{ $label }}">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="Ulangi password baru" class="{{ $input }}">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('user.profil') }}" class="text-sm text-[#5C6B62] px-4 py-2.5">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-6 py-2.5 rounded-full transition">
                <i class="bi bi-check-lg"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>

@endsection