@extends('layouts.user')

@section('title', 'Ajukan Surat Pupuk')

@section('content')

    @php
        $inputClass = 'w-full rounded-lg border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/20';
        $pupuk = [
            'luas' => 'Luas (Ha)',
            'urea' => 'Urea (kg)',
            'npk' => 'NPK (kg)',
            'npk_formula' => 'NPK Formula (kg)',
            'organik' => 'Organik (kg)',
            'za' => 'ZA (kg)',
        ];
        $subsektor = ['Tanaman Pangan', 'Hortikultura', 'Perkebunan', 'Peternakan', 'Petambak'];
    @endphp

    <x-tombol-kembali :href="route('user.surat-pupuk.index')" />

    <h1 class="text-2xl font-semibold text-[#1B4332] mb-1">Ajukan Surat Rekomendasi Pupuk</h1>
    <p class="text-sm text-[#5C6B62] mb-6">Data petani diambil dari anggota poktan. Lengkapi yang masih kosong. Kolom bertanda * wajib diisi.</p>

    <div class="flex items-start gap-3 bg-[#EBF5EE] border border-[#2D6A4F]/25 text-[#1B4332] rounded-2xl p-4 mb-6">
        <i class="bi bi-patch-check-fill text-lg text-[#2D6A4F] mt-0.5"></i>
        <div class="text-sm leading-relaxed">
            <p class="font-medium">
                Terdaftar sebagai pengelola Kelompok Tani <strong>{{ $poktan->nama_kelompok }}</strong>
                @if ($poktan->desa)
                    (Desa {{ $poktan->desa->nama_desa ?? $poktan->desa->nama }})
                @endif
            </p>
            <p class="text-xs text-[#2D6A4F] mt-0.5">
                Pengajuan e-RDKK pupuk bersubsidi ini diajukan secara kolektif untuk <strong>{{ $poktan->anggota->count() }} anggota</strong> terdaftar. Centang anggota yang akan diikutsertakan pada periode ini.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 text-sm rounded-2xl p-4 mb-6">
            <p class="font-semibold mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Pengajuan belum dapat dikirim. Perbaiki kesalahan berikut:</p>
            <ul class="list-disc ml-5 space-y-0.5 text-xs">
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="js-pupuk-error" class="hidden bg-red-50 border border-red-200 text-red-800 text-sm rounded-2xl p-4 mb-6">
        <p class="font-semibold mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Data pengajuan pupuk belum lengkap:</p>
        <ul id="js-pupuk-error-list" class="list-disc ml-5 space-y-0.5 text-xs"></ul>
    </div>

    <form id="form-surat-pupuk" method="POST" action="{{ route('user.surat-pupuk.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white border border-[#E1DCC9] rounded-2xl p-6">
            <p class="flex items-center gap-2 text-sm font-medium text-[#1B4332] mb-4"><i class="bi bi-people"></i><span>Data Kelompok</span></p>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-1.5">Nama Poktan</label>
                    <input type="text" value="{{ $poktan->nama_kelompok }}" readonly class="{{ $inputClass }} bg-[#F5F3EC]">
                </div>
                <div>
                    <label class="block text-sm mb-1.5">Nama Penyuluh (PPL) *</label>
                    @if ($penyuluhOtomatis)
                        <input type="text" name="nama_penyuluh" value="{{ $penyuluhOtomatis['nama'] }}"
                            readonly class="{{ $inputClass }} bg-[#F5F3EC] text-[#1B4332] font-medium">
                        <p class="text-xs text-[#5C6B62] mt-1">
                            Otomatis sesuai wilayah Desa {{ $poktan->desa?->nama_desa ?? $poktan->desa?->nama }}
                        </p>
                    @else
                        <select name="nama_penyuluh" required class="{{ $inputClass }} bg-white">
                            <option value="">-- Pilih Penyuluh Pertanian --</option>
                            @foreach ($penyuluhList as $ppl)
                                <option value="{{ $ppl['nama'] }}" @selected(old('nama_penyuluh') === $ppl['nama'])>
                                    {{ $ppl['nama'] }} (Desa: {{ implode(', ', $ppl['wilayah_desa'] ?? []) }})
                                </option>
                            @endforeach
                        </select>
                    @endif
                    @error('nama_penyuluh') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm mb-1.5">Kode Desa</label>
                    <input type="text" name="kode_desa" value="{{ old('kode_desa', $poktan->desa?->kode_desa) }}" class="{{ $inputClass }}">
                </div>
                <div>
                    <label class="block text-sm mb-1.5">Gapoktan <span class="text-[#5C6B62] font-normal">(opsional)</span></label>
                    <input type="text" name="gapoktan" value="{{ old('gapoktan') }}" class="{{ $inputClass }}">
                </div>
                <div>
                    <label class="block text-sm mb-1.5">Nama Kios Pengecer *</label>
                    <select id="nama_kios" name="nama_kios" required class="{{ $inputClass }} bg-white">
                        <option value="" data-kode="">-- Pilih Kios Pengecer --</option>
                        @foreach ($kiosList as $kios)
                            <option value="{{ $kios['nama'] }}"
                                    data-kode="{{ $kios['kode'] }}"
                                    @selected(old('nama_kios') === $kios['nama'])>
                                {{ $kios['nama'] }} ({{ $kios['desa'] }})
                            </option>
                        @endforeach
                    </select>
                    @error('nama_kios') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm mb-1.5">Kode Kios Pengecer</label>
                    <input type="text" id="kode_kios" name="kode_kios" value="{{ old('kode_kios') }}"
                           readonly placeholder="Otomatis terisi saat kios dipilih"
                           class="{{ $inputClass }} bg-[#F5F3EC] text-[#5C6B62]">
                    @error('kode_kios') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        @foreach ($poktan->anggota as $n => $a)
            @php
                $k = $a->id_poktan_anggotas;
                $cek = old('items') === null || old("items.$k.include");
                $biodataKurang = blank($a->tempat_lahir) || blank($a->tanggal_lahir) || blank($a->nama_ibu_kandung);
            @endphp
            <div class="bg-white border border-[#E1DCC9] rounded-2xl p-6 transition-opacity" data-anggota-card data-anggota-id="{{ $k }}" data-anggota-nama="{{ $a->nama }}" data-max-luas="{{ (float) $a->luas_lahan_ha }}">
                <div class="flex items-center justify-between gap-2 flex-wrap mb-4">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="items[{{ $k }}][include]" value="1" @checked($cek) data-include-cb class="rounded border-[#E1DCC9] text-[#1B4332]">
                        <span class="text-sm font-medium text-[#1B4332]">{{ $n + 1 }}. {{ $a->nama }}</span>
                        <span class="text-xs text-[#5C6B62]">· sertakan dalam pengajuan (SPPT: {{ number_format((float) $a->luas_lahan_ha, 2, ',', '.') }} ha)</span>
                    </label>
                    @if ($biodataKurang)
                        <span class="text-[11px] bg-amber-50 border border-amber-200 text-amber-800 px-2.5 py-0.5 rounded-full">
                            Biodata e-RDKK perlu dilengkapi
                        </span>
                    @endif
                </div>

                @error("items.$k.include")
                    <p class="text-xs text-red-600 mb-3 font-medium">{{ $message }}</p>
                @enderror

                <div data-anggota-fields class="{{ $cek ? '' : 'opacity-50 pointer-events-none' }}">
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach ([
                            ['nama_petani', 'Nama Petani *', 'text', $a->nama],
                            ['nik', 'NIK (KTP) *', 'text', $a->nik],
                            ['tempat_lahir', 'Tempat Lahir *', 'text', $a->tempat_lahir],
                            ['tanggal_lahir', 'Tanggal Lahir *', 'date', $a->tanggal_lahir?->format('Y-m-d')],
                            ['nama_ibu_kandung', 'Nama Ibu Kandung *', 'text', $a->nama_ibu_kandung],
                        ] as [$f, $label, $tipe, $default])
                            <div>
                                <label class="block text-sm mb-1.5">{{ $label }}</label>
                                <input type="{{ $tipe }}" name="items[{{ $k }}][{{ $f }}]" value="{{ old("items.$k.$f", $default) }}"
                                       data-wajib-field="{{ $f }}" data-label-field="{{ rtrim($label, ' *') }}"
                                       @if ($f === 'nik') maxlength="16" inputmode="numeric" @endif class="{{ $inputClass }}">
                                @error("items.$k.$f") <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endforeach

                        <div>
                            <label class="block text-sm mb-1.5">Subsektor *</label>
                            <select name="items[{{ $k }}][subsektor]" class="{{ $inputClass }} bg-white">
                                @foreach ($subsektor as $opsi)
                                    <option value="{{ $opsi }}" @selected(old("items.$k.subsektor", 'Tanaman Pangan') === $opsi)>{{ $opsi }}</option>
                                @endforeach
                            </select>
                            @error("items.$k.subsektor") <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm mb-1.5">Alamat *</label>
                            <input type="text" name="items[{{ $k }}][alamat]" value="{{ old("items.$k.alamat", $a->alamat) }}"
                                   data-wajib-field="alamat" data-label-field="Alamat" class="{{ $inputClass }}">
                            @error("items.$k.alamat") <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-5 space-y-4">
                        @foreach ([0, 1, 2] as $m)
                            <div class="border border-[#E1DCC9] rounded-xl p-4" data-musim-box data-musim-idx="{{ $m }}">
                                <p class="text-sm font-medium text-[#1B4332] mb-3">Musim Tanam {{ $m + 1 }} @if ($m === 0)<span class="text-xs font-normal text-[#5C6B62]">(minimal 1 musim wajib diisi)</span>@endif</p>
                                <div class="mb-3">
                                    <label class="block text-xs mb-1 text-[#5C6B62]">Komoditas (kosongkan jika tidak ditanami)</label>
                                    <input type="text" name="items[{{ $k }}][musim][{{ $m }}][komoditas]" value="{{ old("items.$k.musim.$m.komoditas") }}"
                                           data-musim-komoditas placeholder="mis. Padi" class="{{ $inputClass }}">
                                    @error("items.$k.musim.$m.komoditas") <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    @foreach ($pupuk as $key => $label)
                                        <div>
                                            <label class="block text-xs mb-1 text-[#5C6B62]">{{ $label }}</label>
                                            <input type="number" step="0.01" min="0" name="items[{{ $k }}][musim][{{ $m }}][{{ $key }}]"
                                                   value="{{ old("items.$k.musim.$m.$key", $key === 'luas' ? $a->luas_lahan_ha : '') }}"
                                                   data-musim-angka="{{ $key }}" class="{{ $inputClass }}">
                                            @error("items.$k.musim.$m.$key") <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        <div class="flex justify-end gap-3">
            <a href="{{ route('user.surat-pupuk.index') }}" class="text-sm text-[#5C6B62] px-4 py-2.5">Batal</a>
            <button type="submit" class="flex items-center gap-2 bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-6 py-2.5 rounded-full transition">
                <i class="bi bi-send"></i><span>Kirim Pengajuan</span>
            </button>
        </div>
    </form>

    @include('layouts.partials.konfirmasi')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectKios = document.getElementById('nama_kios');
            const inputKode = document.getElementById('kode_kios');

            function syncKodeKios() {
                const selected = selectKios.options[selectKios.selectedIndex];
                inputKode.value = selected ? (selected.getAttribute('data-kode') || '') : '';
            }

            selectKios.addEventListener('change', syncKodeKios);
            syncKodeKios();

            // Toggle tampilan aktif/nonaktif kartu anggota saat dicentang
            document.querySelectorAll('[data-anggota-card]').forEach(function (card) {
                const cb = card.querySelector('[data-include-cb]');
                const fields = card.querySelector('[data-anggota-fields]');
                cb.addEventListener('change', function () {
                    fields.classList.toggle('opacity-50', !cb.checked);
                    fields.classList.toggle('pointer-events-none', !cb.checked);
                });
            });

            // Validasi sebelum memunculkan modal konfirmasi kirim
            const form = document.getElementById('form-surat-pupuk');
            const errBox = document.getElementById('js-pupuk-error');
            const errList = document.getElementById('js-pupuk-error-list');

            form.addEventListener('submit', function (e) {
                if (form.dataset.terkonfirmasi === '1') return;

                const errors = [];
                if (!selectKios.value) {
                    errors.push('Nama Kios Pengecer wajib dipilih.');
                }

                const cards = Array.from(document.querySelectorAll('[data-anggota-card]'));
                const tercentang = cards.filter(c => c.querySelector('[data-include-cb]').checked);

                if (tercentang.length === 0) {
                    errors.push('Centang minimal satu anggota petani untuk diajukan.');
                }

                tercentang.forEach(function (card) {
                    const nama = card.dataset.anggotaNama || 'Petani';
                    const maxLuas = parseFloat(card.dataset.maxLuas || '0');

                    card.querySelectorAll('[data-wajib-field]').forEach(function (inp) {
                        const val = (inp.value || '').trim();
                        const label = inp.dataset.labelField;
                        if (!val) {
                            errors.push(nama + ': ' + label + ' wajib diisi.');
                        } else if (inp.dataset.wajibField === 'nik' && !/^[0-9]{16}$/.test(val)) {
                            errors.push(nama + ': NIK harus tepat 16 digit angka.');
                        }
                    });

                    let adaMusimLengkap = false;
                    card.querySelectorAll('[data-musim-box]').forEach(function (mbox, idx) {
                        const komoditas = (mbox.querySelector('[data-musim-komoditas]').value || '').trim();
                        const luas = parseFloat(mbox.querySelector('[data-musim-angka="luas"]').value || '0');
                        let totalPupuk = 0;
                        ['urea', 'npk', 'npk_formula', 'organik', 'za'].forEach(function (k) {
                            totalPupuk += parseFloat(mbox.querySelector('[data-musim-angka="' + k + '"]').value || '0');
                        });

                        const musimLabel = 'Musim Tanam ' + (idx + 1);
                        if (komoditas !== '' || totalPupuk > 0) {
                            if (komoditas === '') {
                                errors.push(nama + ' (' + musimLabel + '): Komoditas wajib diisi.');
                            }
                            if (luas <= 0) {
                                errors.push(nama + ' (' + musimLabel + '): Luas tanam (Ha) wajib lebih dari 0.');
                            } else if (maxLuas > 0 && luas > maxLuas) {
                                errors.push(nama + ' (' + musimLabel + '): Luas tanam (' + luas + ' ha) melebihi luas SPPT anggota (' + maxLuas + ' ha).');
                            }
                            if (totalPupuk <= 0) {
                                errors.push(nama + ' (' + musimLabel + '): Isi minimal satu jenis pupuk (kg) > 0.');
                            }
                            if (komoditas !== '' && luas > 0 && totalPupuk > 0) {
                                adaMusimLengkap = true;
                            }
                        }
                    });

                    if (!adaMusimLengkap) {
                        errors.push(nama + ': Wajib mengisi minimal 1 Musim Tanam lengkap (Komoditas, Luas Tanam > 0, dan jumlah pupuk > 0).');
                    }
                });

                if (errors.length > 0) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    errList.innerHTML = errors.map(msg => '<li>' + msg + '</li>').join('');
                    errBox.classList.remove('hidden');
                    errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                errBox.classList.add('hidden');
                form.dataset.judul = 'Kirim Pengajuan Pupuk Bersubsidi?';
                form.dataset.konfirmasi = 'Anda akan mengajukan e-RDKK pupuk untuk ' + tercentang.length + ' anggota ke Admin UPTD. Pastikan seluruh kebutuhan pupuk tiap musim sudah sesuai.';
                form.dataset.tombol = 'Ya, Kirim Pengajuan';
                form.dataset.tipe = 'normal';
            }, true);
        });
    </script>

@endsection