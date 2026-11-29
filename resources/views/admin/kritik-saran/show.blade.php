@extends('layouts.admin')

@section('title', 'Detail Kritik & Saran')

@section('content')

    @php
        $bintang = max(1, min(5, (int) ($kritikSaran->rating ?? 5)));
        $labelRating = match ($bintang) {
            1 => 'Sangat Kurang',
            2 => 'Kurang Puas',
            3 => 'Cukup Baik',
            4 => 'Puas',
            default => 'Sangat Puas',
        };
        $labelKategori = match ($kritikSaran->kategori) {
            'poktan'      => 'Kelembagaan Poktan',
            'surat'       => 'Layanan Surat',
            'pupuk_solar' => 'Pupuk & BBM Solar',
            default       => 'Umum & Lainnya',
        };
    @endphp

    <div class="flex items-center justify-between gap-3 flex-wrap mb-4">
        <x-tombol-kembali :href="route('admin.kritiksaran.index')" />

        <a href="{{ route('admin.kritiksaran.kelola', $kritikSaran) }}"
           class="inline-flex items-center gap-1.5 bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-xs font-medium px-4 py-2 rounded-full transition">
            <i class="bi bi-sliders"></i> Kelola & Tanggapi
        </a>
    </div>

    <div class="bg-white border border-[#E1DCC9] rounded-2xl p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap pb-4 border-b border-[#E1DCC9]">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <p class="text-xs font-semibold tracking-wider text-[#2D6A4F] uppercase">{{ $labelKategori }}</p>
                    <span class="text-[#E1DCC9]">•</span>
                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#1B4332] bg-[#FAF6E8] border border-[#E6D7A3] px-2.5 py-0.5 rounded-full">
                        @for ($s = 1; $s <= 5; $s++)
                            <i class="bi {{ $s <= $bintang ? 'bi-star-fill text-[#C9A227]' : 'bi-star text-[#D8D2B8]' }}"></i>
                        @endfor
                        <span class="ml-1">{{ $bintang }}/5 ({{ $labelRating }})</span>
                    </span>
                </div>

                <h1 class="text-xl font-semibold text-[#1B4332] mt-1.5">{{ $kritikSaran->user?->name ?? 'Pengguna' }}</h1>
                <p class="text-xs text-[#5C6B62] mt-0.5">
                    {{ $kritikSaran->user?->email ?? '-' }} · Dikirim {{ $kritikSaran->created_at->translatedFormat('d F Y, H:i') }}
                </p>
            </div>

            <span @class([
                'text-xs px-3.5 py-1.5 rounded-full font-semibold',
                'bg-amber-100 text-amber-800' => $kritikSaran->status === 'baru',
                'bg-emerald-100 text-emerald-800' => $kritikSaran->status === 'ditanggapi',
            ])>
                {{ $kritikSaran->status === 'ditanggapi' ? 'Ditanggapi' : 'Baru' }}
            </span>
        </div>

        {{-- Ringkasan Rating Kepuasan --}}
        <div class="flex items-center justify-between gap-4 flex-wrap rounded-2xl bg-[#F5F3EC] border border-[#E1DCC9] px-4 py-3">
            <span class="text-xs font-medium text-[#5C6B62]">Penilaian Kepuasan Layanan</span>
            <div class="flex items-center gap-2">
                <div class="inline-flex items-center gap-1 text-base" aria-label="Rating {{ $bintang }} dari 5 bintang">
                    @for ($s = 1; $s <= 5; $s++)
                        <i class="bi {{ $s <= $bintang ? 'bi-star-fill text-[#C9A227]' : 'bi-star text-[#D8D2B8]' }}"></i>
                    @endfor
                </div>
                <span class="text-xs font-semibold text-[#14231C]">{{ $bintang }} / 5 · {{ $labelRating }}</span>
            </div>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C9086] mb-2">Isi Kritik & Saran Petani</p>
            <div class="rounded-2xl bg-[#FAF9F4] border border-[#E1DCC9] p-4 text-sm text-[#14231C] leading-relaxed whitespace-pre-line">{{ $kritikSaran->isi }}</div>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C9086] mb-2">Tanggapan Resmi UPTD</p>
            @if ($kritikSaran->tanggapan_admin)
                <div class="rounded-2xl bg-[#F4F8F5] border-l-4 border-[#2D6A4F] p-4 text-sm text-[#14231C] leading-relaxed whitespace-pre-line">{{ $kritikSaran->tanggapan_admin }}</div>
                <p class="text-xs text-[#8C9086] mt-2">Terakhir diperbarui {{ $kritikSaran->updated_at->translatedFormat('d F Y, H:i') }}</p>
            @else
                <p class="text-sm text-[#5C6B62] italic">Belum ada tanggapan dari petugas UPTD.</p>
            @endif
        </div>
    </div>

@endsection