@extends('layouts.admin')

@section('title', 'Edit Akun Petani')

@section('content')

    @php
        $input = 'w-full rounded-lg border border-[#E1DCC9] px-3 py-2 text-sm focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/20';
        $sk = old('konsumen_pengguna', $petani->konsumen_pengguna);
        $perluKapal = in_array($sk, ['usaha_perikanan', 'transportasi_motor_tempel'], true);
        $anggotaPoktan = $petani->poktanAnggota;
    @endphp

    <x-tombol-kembali :href="route('admin.petani.index')" />

    <h1 class="text-2xl font-semibold text-[#1B4332] mb-6">Edit Akun Petani</h1>

    @if ($errors->any())
        <div class="mb-5 max-w-3xl rounded-2xl bg-red-50 border border-red-200 text-red-800 px-5 py-4 text-sm">
            <p class="font-semibold mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Perubahan akun belum tersimpan. Periksa kembali isian berikut:</p>
            <ul class="list-disc ml-5 space-y-0.5 text-xs">
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.petani.update', $petani) }}"
          data-judul="Simpan Perubahan Akun Petani?"
          data-konfirmasi="Perubahan biodata dan status aktif akun untuk {{ $petani->name }} akan langsung diterapkan."
          data-tombol="Ya, Simpan Perubahan" data-tipe="normal"
          class="bg-white border border-[#E1DCC9] rounded-2xl p-6 space-y-5 max-w-3xl">
        @csrf
        @method('PUT')

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required value="{{ old('name', $petani->name) }}" class="{{ $input }}">
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Email *</label>
                <input type="email" name="email" required value="{{ old('email', $petani->email) }}" class="{{ $input }}">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">NIK (16 Digit) *</label>
                <input type="text" name="nik" required maxlength="16" pattern="[0-9]{16}" title="NIK harus tepat 16 digit angka" inputmode="numeric"
                       value="{{ old('nik', $petani->nik) }}" class="{{ $input }}">
                @error('nik') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">No. HP/WA *</label>
                <input type="text" name="no_hp" required pattern="[0-9]{10,15}" title="Nomor HP harus 10–15 digit angka" inputmode="numeric"
                       value="{{ old('no_hp', $petani->no_hp) }}" class="{{ $input }}">
                @error('no_hp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Status Akun *</label>
                <select name="aktif" required class="{{ $input }} bg-white">
                    <option value="1" @selected((int) old('aktif', $petani->aktif) === 1)>Aktif</option>
                    <option value="0" @selected((int) old('aktif', $petani->aktif) === 0)>Nonaktif</option>
                </select>
                @error('aktif') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Konsumen Pengguna *</label>
                <select name="konsumen_pengguna" id="konsumen_pengguna" required class="{{ $input }} bg-white"
                        onchange="const perlu = ['usaha_perikanan', 'transportasi_motor_tempel'].includes(this.value); document.getElementById('wrap_kapal_admin').classList.toggle('hidden', !perlu); document.getElementById('nama_kapal_admin').required = perlu;">
                    <option value="">-- Pilih --</option>
                    @foreach ($konsumen as $key => $text)
                        <option value="{{ $key }}" @selected($sk === $key)>{{ $text }}</option>
                    @endforeach
                </select>
                @error('konsumen_pengguna') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm mb-1">Alamat *</label>
                <textarea name="alamat" rows="2" required minlength="5" maxlength="500" class="{{ $input }}">{{ old('alamat', $petani->alamat) }}</textarea>
                @error('alamat') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm mb-1">Jenis Usaha *</label>
                <input type="text" name="jenis_usaha" required value="{{ old('jenis_usaha', $petani->jenis_usaha) }}" class="{{ $input }}">
                @error('jenis_usaha') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div id="wrap_kapal_admin" class="sm:col-span-2 {{ $perluKapal ? '' : 'hidden' }}">
                <label class="block text-sm mb-1">Nama Kapal * <span class="text-[#5C6B62] font-normal">(untuk usaha perikanan atau motor tempel)</span></label>
                <input type="text" name="nama_kapal" id="nama_kapal_admin" {{ $perluKapal ? 'required' : '' }} value="{{ old('nama_kapal', $petani->nama_kapal) }}" class="{{ $input }}">
                @error('nama_kapal') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="rounded-xl bg-[#F5F3EC] p-4 space-y-1">
            <p class="text-sm font-medium text-[#1B4332]">Keanggotaan Kelompok Tani (Poktan)</p>
            @if ($anggotaPoktan && $anggotaPoktan->poktan)
                <div class="flex items-center justify-between gap-2 flex-wrap pt-1">
                    <p class="text-sm font-semibold text-[#14231C]">
                        {{ $anggotaPoktan->poktan->nama_kelompok }}
                        <span class="text-xs font-normal text-[#5C6B62]">· Jabatan: {{ ucfirst($anggotaPoktan->jabatan) }}</span>
                    </p>
                    <a href="{{ route('admin.poktan.kelola', $anggotaPoktan->poktan) }}" class="text-xs font-medium text-[#2D6A4F] hover:underline">
                        Kelola di Modul Poktan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @else
                <p class="text-sm text-[#5C6B62]">Belum tergabung dalam Kelompok Tani manapun.</p>
            @endif
            <p class="text-xs text-[#5C6B62] pt-1">Keanggotaan dikelola langsung melalui modul Kelompok Tani untuk menjaga konsistensi data luas lahan SPPT dan NIK.</p>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.petani.index') }}" class="text-sm text-[#5C6B62] px-4 py-2.5">Batal</a>
            <button type="submit" class="bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-6 py-2.5 rounded-full transition">Simpan Perubahan</button>
        </div>
    </form>

    @include('layouts.partials.konfirmasi')

@endsection