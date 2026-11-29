@extends('layouts.user')

@section('title', 'Kritik, Saran & Ulasan')

@section('content')

    <div class="flex items-center justify-between flex-wrap gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-[#1B4332]">Kritik, Saran & Ulasan</h1>
            <p class="text-sm text-[#5C6B62] mt-0.5">Beri penilaian bintang serta sampaikan masukan untuk pelayanan UPTD Warungkondang.</p>
        </div>
        <<a href="{{ url('/kritik-saran') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B4332] bg-[#EAF2EC] hover:bg-[#dce8df] px-4 py-2 rounded-full transition">
            <i class="bi bi-globe2"></i> Lihat Forum Publik
        </a>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 text-sm text-emerald-900 flex items-center gap-3">
            <i class="bi bi-check-circle-fill text-lg text-emerald-600"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Form kirim --}}
    <form method="POST" action="{{ route('user.kritiksaran.store') }}" class="bg-white border border-[#E1DCC9] rounded-2xl p-6 space-y-5 mb-8">
        @csrf

        {{-- Rating Bintang --}}
        <div>
            <label class="block text-sm font-medium text-[#14231C] mb-2">Penilaian Kepuasan Layanan</label>
            <div class="flex items-center gap-3 flex-wrap">
                <div id="user-star-picker" class="inline-flex items-center gap-1.5" role="radiogroup" aria-label="Pilih rating 1 sampai 5 bintang">
                    @for ($b = 1; $b <= 5; $b++)
                        <button type="button" data-star="{{ $b }}"
                                class="user-star-btn text-2xl transition transform hover:scale-110 focus:outline-none text-[#C9A227]"
                                aria-label="{{ $b }} Bintang">
                            <i class="bi bi-star-fill"></i>
                        </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="user-rating-input" value="{{ old('rating', 5) }}">
                <span id="user-rating-label" class="text-xs font-semibold text-[#1B4332] bg-[#EAF2EC] px-3 py-1 rounded-full">
                    5 / 5 · Sangat Puas
                </span>
            </div>
            @error('rating') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Kategori --}}
        <div>
            <label class="block text-sm font-medium text-[#14231C] mb-2">Topik Layanan</label>
            @php
                $selectedKat = old('kategori', 'poktan');
                $opsiKategori = [
                    'poktan'      => ['bi-people-fill', 'Poktan'],
                    'surat'       => ['bi-envelope-paper', 'Surat'],
                    'pupuk_solar' => ['bi-fuel-pump', 'Pupuk/Solar'],
                    'lainnya'     => ['bi-three-dots', 'Lainnya'],
                ];
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach ($opsiKategori as $val => [$icon, $label])
                    @php $aktif = $selectedKat === $val; @endphp
                    <label class="kategori-opt relative flex flex-col items-center gap-2 border rounded-xl px-3 py-3 cursor-pointer transition-colors {{ $aktif ? 'border-[#2D6A4F] bg-[#EAF2EC]' : 'border-[#E1DCC9] hover:border-[#2D6A4F]' }}"
                        data-value="{{ $val }}">
                        <i class="{{ $icon }} bi text-lg text-[#1B4332]"></i>
                        <span class="text-xs font-medium text-[#14231C]">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            <input type="hidden" name="kategori" id="kategori-input" value="{{ $selectedKat }}">
            @error('kategori') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Isi Pesan --}}
        <div>
            <label for="isi" class="block text-sm font-medium text-[#14231C] mb-2">Isi Ulasan / Pesan</label>
            <textarea id="isi" name="isi" rows="4"
                      placeholder="Tulis pengalaman, kritik, saran, atau pertanyaan Anda di sini..."
                      class="w-full rounded-xl border border-[#E1DCC9] bg-[#FAF9F5] focus:bg-white px-4 py-3.5 text-sm text-[#14231C] leading-relaxed focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/20 transition">{{ old('isi') }}</textarea>
            @error('isi') <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between flex-wrap gap-3">
            <p class="text-xs text-[#5C6B62]">
                <i class="bi bi-info-circle text-[#2D6A4F]"></i>
                Kiriman Anda akan tampil di halaman ulasan publik atas nama <strong>{{ auth()->user()->name }}</strong>.
            </p>
            <button type="submit" class="inline-flex items-center gap-2 bg-[#1B4332] hover:bg-[#153629] text-white text-sm font-medium px-6 py-2.5 rounded-full transition">
                <i class="bi bi-send"></i>
                <span>Kirim Ulasan</span>
            </button>
        </div>
    </form>

    {{-- Riwayat --}}
    <h2 class="text-sm font-medium text-[#5C6B62] mb-3">Riwayat Kiriman Anda ({{ $riwayat->count() }})</h2>

    @if ($riwayat->isEmpty())
        <div class="bg-white border border-[#E1DCC9] rounded-2xl px-6 py-14 text-center">
            <i class="bi bi-chat-square-text text-3xl text-[#5C6B62]"></i>
            <p class="text-sm text-[#5C6B62] mt-3">Belum ada ulasan atau kritik/saran yang Anda kirim.</p>
        </div>
    @else
        <div class="bg-white border border-[#E1DCC9] rounded-2xl divide-y divide-[#E1DCC9] overflow-hidden">
            @foreach ($riwayat as $item)
                @php
                    [$catIcon, $catLabel] = match ($item->kategori) {
                        'poktan'      => ['bi-people-fill', 'Kelembagaan Poktan'],
                        'surat'       => ['bi-envelope-paper', 'Layanan Surat'],
                        'pupuk_solar' => ['bi-fuel-pump', 'Pupuk & BBM Solar'],
                        default       => ['bi-three-dots', 'Umum & Lainnya'],
                    };
                    $statusColor = $item->status === 'ditanggapi'
                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                        : 'bg-amber-50 text-amber-700 border-amber-200';
                    $statusLabel = $item->status === 'ditanggapi' ? 'Ditanggapi' : 'Menunggu Balasan';
                    $bintang = max(1, min(5, (int) ($item->rating ?? 5)));
                @endphp
                <div class="px-5 py-4">
                    <div class="flex items-start gap-4">
                        <span class="w-10 h-10 rounded-full bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-lg shrink-0">
                            <i class="{{ $catIcon }} bi"></i>
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-3 flex-wrap mb-1">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <p class="font-medium text-[#14231C]">{{ $catLabel }}</p>
                                    <span class="inline-flex items-center gap-0.5 text-xs">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <i class="bi {{ $s <= $bintang ? 'bi-star-fill text-[#C9A227]' : 'bi-star text-[#D8D2B8]' }}"></i>
                                        @endfor
                                    </span>
                                </div>
                                <span class="text-xs px-2.5 py-1 rounded-full border {{ $statusColor }} shrink-0">{{ $statusLabel }}</span>
                            </div>
                            <p class="text-sm text-[#14231C] whitespace-pre-line">{{ $item->isi }}</p>
                            <p class="text-xs text-[#5C6B62] mt-2">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</p>

                            @if ($item->tanggapan_admin)
                                <div class="bg-[#F5F3EC] border border-[#E1DCC9] rounded-xl p-3.5 mt-3">
                                    <p class="flex items-center gap-1.5 text-xs font-semibold text-[#1B4332] mb-1">
                                        <i class="bi bi-patch-check-fill text-[#2D6A4F]"></i> Tanggapan Resmi UPTD
                                    </p>
                                    <p class="text-sm text-[#14231C] whitespace-pre-line">{{ $item->tanggapan_admin }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <script>
        (function () {
            // Pilih kategori
            document.querySelectorAll('.kategori-opt').forEach(function (opt) {
                opt.addEventListener('click', function () {
                    var input = document.getElementById('kategori-input');
                    document.querySelectorAll('.kategori-opt').forEach(function (el) {
                        el.classList.remove('border-[#2D6A4F]', 'bg-[#EAF2EC]');
                        el.classList.add('border-[#E1DCC9]');
                    });
                    opt.classList.remove('border-[#E1DCC9]');
                    opt.classList.add('border-[#2D6A4F]', 'bg-[#EAF2EC]');
                    input.value = opt.dataset.value;
                });
            });

            // Pilih bintang
            var starBtns = document.querySelectorAll('.user-star-btn');
            var ratingInput = document.getElementById('user-rating-input');
            var ratingLabel = document.getElementById('user-rating-label');
            var labels = {
                1: '1 / 5 · Sangat Kurang',
                2: '2 / 5 · Kurang Puas',
                3: '3 / 5 · Cukup Baik',
                4: '4 / 5 · Puas',
                5: '5 / 5 · Sangat Puas'
            };

            function renderStars(val) {
                var n = parseInt(val || 5, 10);
                starBtns.forEach(function (btn) {
                    var s = parseInt(btn.dataset.star, 10);
                    var icon = btn.querySelector('i');
                    if (s <= n) {
                        btn.classList.add('text-[#C9A227]');
                        btn.classList.remove('text-[#D8D2B8]');
                        if (icon) icon.className = 'bi bi-star-fill';
                    } else {
                        btn.classList.remove('text-[#C9A227]');
                        btn.classList.add('text-[#D8D2B8]');
                        if (icon) icon.className = 'bi bi-star';
                    }
                });
                if (ratingLabel && labels[n]) ratingLabel.textContent = labels[n];
            }

            if (ratingInput) {
                renderStars(ratingInput.value);
                starBtns.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        ratingInput.value = btn.dataset.star;
                        renderStars(btn.dataset.star);
                    });
                });
            }
        })();
    </script>

@endsection