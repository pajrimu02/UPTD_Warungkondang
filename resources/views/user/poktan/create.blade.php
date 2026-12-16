@extends('layouts.user')

@section('title', 'Ajukan Poktan')

@section('content')

    @php
        $inputClass = 'w-full rounded-lg border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/20';
    @endphp
    <div>
        <x-tombol-kembali :href="route('user.poktan')" />
    </div>

    <h1 class="text-2xl font-semibold text-[#1B4332] mb-6">Ajukan Poktan</h1>

    @include('user.poktan._stepper', ['aktif' => 1])

    @if ($errors->any())
        <div class="mb-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 px-4 py-3.5 text-sm">
            <p class="font-medium mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Pengajuan belum tersimpan:</p>
            <ul class="list-disc ml-5 space-y-0.5 text-xs">
                @foreach ($errors->all() as $pesan) <li>{{ $pesan }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('user.poktan.store') }}"
          data-judul="Buat Kelompok Tani Baru?"
          data-konfirmasi="Anda akan terdaftar otomatis sebagai Ketua Poktan dan mendapatkan kode undangan untuk dibagikan ke anggota."
          data-tombol="Ya, Buat Poktan" data-tipe="normal"
          class="bg-white border border-[#E1DCC9] rounded-2xl p-6 space-y-5">
        @csrf

        <div>
            <label class="block text-sm mb-1.5">Nama Kelompok Tani *</label>
            <input type="text" name="nama_kelompok" required minlength="3" maxlength="255" value="{{ old('nama_kelompok') }}" placeholder="mis. Poktan Tani Makmur" class="{{ $inputClass }}">
            @error('nama_kelompok') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm mb-1.5">Desa *</label>
            <select name="desa_id" required class="{{ $inputClass }} bg-white">
                <option value="">-- Pilih desa --</option>
                @foreach ($desas as $d)
                    <option value="{{ $d->id_desas }}" @selected(old('desa_id') == $d->id_desas)>
                        {{ $d->nama }}@if ($d->batasHa() !== null) (sisa {{ number_format($d->sisaHa(), 2, ',', '.') }} ha{{ $d->memakaiBatasBawaan() ? ', batas sementara' : '' }})@endif
                    </option>
                @endforeach
            </select>
            @error('desa_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            @if ($desas->isEmpty())
                <p class="text-xs text-amber-700 mt-1">Data desa belum diisi admin. Hubungi petugas UPTD.</p>
            @else
                <p class="text-xs text-[#8C9086] mt-1">LBS = Luas Baku Sawah. Total lahan anggota tidak boleh melebihi sisa ini.</p>
            @endif
        </div>

        <div>
            <label class="block text-sm mb-1.5">Alamat / Sekretariat *</label>
            <textarea name="alamat" rows="3" required minlength="5" maxlength="500" class="{{ $inputClass }}">{{ old('alamat') }}</textarea>
            @error('alamat') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="text-sm bg-[#EAF2EC] rounded-xl px-4 py-3 text-[#3F5148] leading-relaxed">
            <i class="bi bi-info-circle text-[#2D6A4F]"></i>
            Setelah ini Anda mendapat <b>kode undangan</b> untuk dibagikan ke anggota. Setiap anggota mengisi data dan mengunggah berkasnya sendiri. Anda hanya perlu melengkapi data Anda sebagai ketua.
        </div>

        <div class="flex justify-end gap-3 pt-1">
            <a href="{{ route('user.poktan') }}" class="text-sm text-[#5C6B62] px-4 py-2.5">Batal</a>
            <button type="submit" @disabled($desas->isEmpty()) class="inline-flex items-center gap-2 bg-[#1B4332] disabled:opacity-40 text-white text-sm px-6 py-2.5 rounded-full">
                Lanjut: Tambah Anggota <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </form>

@endsection