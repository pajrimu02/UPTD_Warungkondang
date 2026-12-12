@extends('layouts.user')

@section('title', 'Ajukan Surat Solar')

@section('content')

    @php
        $inputClass = 'w-full rounded-lg border border-[#E1DCC9] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/20';
        $sk = old('status_konsumen', $isian['status_konsumen']);
        $perluKapal = in_array($sk, ['usaha_perikanan', 'transportasi_motor_tempel']);
        $mesin = [
            'traktor_roda_dua' => 'Traktor Roda Dua (Hand Tractor)',
            'traktor_roda_empat' => 'Traktor Roda Empat',
            'pompa_air' => 'Pompa Air',
            'rmu' => 'RMU (Rice Milling Unit / Mesin Penggilingan Padi)',
            'mesin_pemotong_rumput' => 'Mesin Pemotong Rumput',
            'power_thresher' => 'Power Thresher (Mesin Perontok Padi)',
            'lainnya' => 'Lainnya',
        ];
    @endphp

    <x-tombol-kembali :href="route('user.surat-solar.index')" />

    <h1 class="text-2xl font-semibold text-[#1B4332] mb-1">Ajukan Surat Rekomendasi Solar</h1>
    <p class="text-sm text-[#5C6B62] mb-6">Data pemohon diambil dari profil kamu. Periksa dan lengkapi. Kolom bertanda * wajib diisi.</p>

    @if ($poktan)
        <div class="bg-[#EAF2EC] border border-[#2D6A4F]/20 rounded-xl p-4 mb-6 text-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#2D6A4F]">Terdaftar dalam Kelompok Tani</p>
            <p class="font-semibold text-[#1B4332] mt-0.5">{{ $poktan->nama_kelompok }}</p>
            <p class="text-[#5C6B62] mt-0.5">Ketua: {{ $poktan->nama_ketua }}@if ($poktan->desa) · Desa {{ $poktan->desa->nama }}@endif</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-800 px-5 py-4 text-sm">
            <p class="font-semibold mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Pengajuan belum dapat dikirim. Periksa kembali isian berikut:</p>
            <ul class="list-disc ml-5 space-y-0.5 text-xs">
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="form-surat-solar" method="POST" action="{{ route('user.surat-solar.store') }}" enctype="multipart/form-data"
          data-judul="Kirim Pengajuan Surat BBM?"
          data-konfirmasi="Pastikan seluruh data pemohon, rincian alat/mesin, dan berkas pendukung (KTP, SKU, Foto Mesin) sudah benar sebelum dikirim ke Admin UPTD."
          data-tombol="Ya, Kirim Pengajuan" data-tipe="normal"
          class="bg-white border border-[#E1DCC9] rounded-2xl p-6 space-y-8">
        @csrf

        {{-- Data pemohon --}}
        <div>
            <p class="flex items-center gap-2 text-sm font-medium text-[#1B4332] mb-4"><i class="bi bi-person-vcard"></i><span>Data Pemohon</span></p>
            <div class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm mb-1.5">Nama *</label>
                        <input type="text" name="nama_pemohon" required value="{{ old('nama_pemohon', $isian['nama_pemohon']) }}" class="{{ $inputClass }}">
                        @error('nama_pemohon') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm mb-1.5">NIK *</label>
                        <input type="text" name="nik" required pattern="[0-9]{16}" title="NIK harus 16 digit angka" value="{{ old('nik', $isian['nik']) }}" maxlength="16" inputmode="numeric" class="{{ $inputClass }}">
                        @error('nik') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm mb-1.5">Alamat *</label>
                    <input type="text" name="alamat" required value="{{ old('alamat', $isian['alamat']) }}" class="{{ $inputClass }}">
                    @error('alamat') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm mb-1.5">No. HP/WA *</label>
                    <input type="text" name="no_hp" required pattern="[0-9]{10,15}" title="Nomor HP harus 10–15 digit angka" inputmode="numeric" value="{{ old('no_hp', $isian['no_hp']) }}" placeholder="08xxxxxxxxxx" class="{{ $inputClass }}">
                    @error('no_hp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm mb-1.5">Konsumen Pengguna *</label>
                    <select name="status_konsumen" id="status_konsumen" required class="{{ $inputClass }} bg-white"
                        onchange="const perlu = ['usaha_perikanan','transportasi_motor_tempel'].includes(this.value); document.getElementById('wrap_kapal').classList.toggle('hidden', !perlu); document.getElementById('nama_kapal').required = perlu;">
                        <option value="">-- Pilih --</option>
                        @foreach ($konsumen as $key => $text)
                            <option value="{{ $key }}" @selected($sk === $key)>{{ $text }}</option>
                        @endforeach
                    </select>
                    @error('status_konsumen') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm mb-1.5">Jenis Usaha *</label>
                    <input type="text" name="jenis_usaha" required value="{{ old('jenis_usaha', $isian['jenis_usaha']) }}" placeholder="mis. Petani padi, penggilingan gabah, dll" class="{{ $inputClass }}">
                    @error('jenis_usaha') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div id="wrap_kapal" class="{{ $perluKapal ? '' : 'hidden' }}">
                    <label class="block text-sm mb-1.5">Nama Kapal * <span class="text-[#5C6B62] font-normal">(khusus perikanan / motor tempel)</span></label>
                    <input type="text" name="nama_kapal" id="nama_kapal" {{ $perluKapal ? 'required' : '' }} value="{{ old('nama_kapal', $isian['nama_kapal']) }}" class="{{ $inputClass }}">
                    @error('nama_kapal') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <hr class="border-[#E1DCC9]">

        {{-- Data permohonan pembelian JBT/JBKP & alat/mesin --}}
        <div>
            <p class="flex items-start gap-2 text-sm font-medium text-[#1B4332] mb-4">
                <i class="bi bi-gear-wide-connected mt-0.5"></i>
                <span>Mengajukan permohonan pembelian JBT atau JBKP menggunakan Surat Rekomendasi dengan data/informasi sebagai berikut:</span>
            </p>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm mb-1.5">Jenis Alat/Mesin *</label>
                    <select name="jenis_alat_mesin" id="jenis_alat_mesin" required class="{{ $inputClass }} bg-white"
                        onchange="const lain = this.value === 'lainnya'; document.getElementById('wrap_jenis_lain').classList.toggle('hidden', !lain); document.getElementById('jenis_alat_mesin_lainnya').required = lain;">
                        <option value="">-- Pilih --</option>
                        @foreach ($mesin as $key => $text)
                            <option value="{{ $key }}" @selected(old('jenis_alat_mesin') === $key)>{{ $text }}</option>
                        @endforeach
                    </select>
                    @error('jenis_alat_mesin') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div id="wrap_jenis_lain" class="{{ old('jenis_alat_mesin') === 'lainnya' ? '' : 'hidden' }}">
                    <label class="block text-sm mb-1.5">Sebutkan Jenis Alat/Mesin Lainnya *</label>
                    <input type="text" name="jenis_alat_mesin_lainnya" id="jenis_alat_mesin_lainnya" {{ old('jenis_alat_mesin') === 'lainnya' ? 'required' : '' }} value="{{ old('jenis_alat_mesin_lainnya') }}" class="{{ $inputClass }}">
                    @error('jenis_alat_mesin_lainnya') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm mb-1.5">Fungsi Alat/Mesin *</label>
                    <input type="text" name="fungsi_alat_mesin" required value="{{ old('fungsi_alat_mesin') }}" placeholder="mis. Menggiling gabah menjadi beras" class="{{ $inputClass }}">
                    @error('fungsi_alat_mesin') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm mb-1.5">Jumlah Alat/Mesin *</label>
                        <input type="number" min="1" max="100" required name="jumlah_alat_mesin" value="{{ old('jumlah_alat_mesin', 1) }}" class="{{ $inputClass }}">
                        @error('jumlah_alat_mesin') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm mb-1.5">Daya Alat/Mesin</label>
                        <input type="text" name="daya_alat_mesin" value="{{ old('daya_alat_mesin') }}" placeholder="mis. 8.5 HP" class="{{ $inputClass }}">
                        @error('daya_alat_mesin') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm mb-1.5">Lama Penggunaan Alat/Mesin</label>
                        <input type="text" name="lama_penggunaan" value="{{ old('lama_penggunaan') }}" placeholder="mis. 8 jam/hari" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="block text-sm mb-1.5">Lama Operasi Alat/Mesin</label>
                        <input type="text" name="lama_operasi" value="{{ old('lama_operasi') }}" placeholder="mis. 6 hari/minggu" class="{{ $inputClass }}">
                    </div>
                </div>
            </div>
        </div>

        <hr class="border-[#E1DCC9]">

        {{-- Volume BBM --}}
        <div>
            <p class="flex items-center gap-2 text-sm font-medium text-[#1B4332] mb-4"><i class="bi bi-fuel-pump"></i><span>Usulan Volume BBM</span></p>
            <div class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm mb-1.5">Usulan Volume Konsumsi (Liter) *</label>
                        <input type="number" step="0.01" min="1" max="10000" required name="usulan_volume_konsumsi" value="{{ old('usulan_volume_konsumsi') }}" class="{{ $inputClass }}">
                        @error('usulan_volume_konsumsi') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm mb-1.5">Periode *</label>
                        <select name="volume_periode" required class="{{ $inputClass }} bg-white">
                            <option value="minggu" @selected(old('volume_periode') === 'minggu')>Per Minggu</option>
                            <option value="bulan" @selected(old('volume_periode') === 'bulan')>Per Bulan</option>
                            <option value="tiga_bulan" @selected(old('volume_periode') === 'tiga_bulan')>Per 3 Bulan (1 Musim Tanam)</option>
                        </select>
                        @error('volume_periode') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm mb-1.5">Estimasi Sisa JBT/JBKP (Liter) <span class="text-[#5C6B62] font-normal">(opsional)</span></label>
                    <input type="number" step="0.01" min="0" name="estimasi_sisa_liter" value="{{ old('estimasi_sisa_liter') }}" class="{{ $inputClass }}">
                </div>

                <div class="rounded-xl bg-[#FAF9F4] border border-[#E1DCC9] p-4 text-xs text-[#5C6B62] leading-relaxed">
                    Apabila Surat Rekomendasi tidak dipergunakan sebagaimana mestinya dan tidak sesuai dengan ketentuan peraturan perundang-undangan, kami bersedia Surat Rekomendasi dicabut dan diproses secara hukum sesuai dengan ketentuan peraturan perundang-undangan.
                </div>
            </div>
        </div>

        <hr class="border-[#E1DCC9]">

        {{-- Berkas --}}
        <div>
            <p class="flex items-center gap-2 text-sm font-medium text-[#1B4332] mb-4"><i class="bi bi-paperclip"></i><span>Berkas Pendukung</span></p>
            <div class="space-y-3">
                @php
                    $berkasSolar = [
                        'file_ktp' => ['Upload KTP', '.jpg,.jpeg,.png,.pdf', 'JPG/PNG/PDF, maks 2 MB'],
                        'file_sku' => ['Upload Surat Keterangan Usaha (SKU)', '.jpg,.jpeg,.png,.pdf', 'JPG/PNG/PDF, maks 2 MB'],
                        'file_foto_mesin' => ['Upload Foto Alat/Mesin yang Digunakan', '.jpg,.jpeg,.png', 'JPG/PNG, maks 2 MB'],
                    ];
                @endphp

                @foreach ($berkasSolar as $field => [$label, $accept, $ket])
                    <div class="border border-dashed border-[#E1DCC9] rounded-xl p-4 hover:border-[#2D6A4F] transition-colors" data-berkas-box>
                        <div class="flex items-center justify-between gap-3 flex-wrap">
                            <label class="flex items-center gap-3 cursor-pointer flex-1 min-w-[200px]">
                                <i class="bi bi-cloud-arrow-up text-xl text-[#5C6B62]" data-ikon-file></i>
                                <div class="min-w-0">
                                    <span class="block text-sm text-[#5C6B62] truncate" data-nama-file>
                                        {{ $label }} <span class="text-xs">({{ $ket }}) *</span>
                                    </span>
                                    <span class="hidden text-[11px] text-[#2D6A4F]" data-info-file></span>
                                </div>
                                <input type="file" name="{{ $field }}" accept="{{ $accept }}" required
                                       data-berkas-solar
                                       data-label-awal="{{ $label }} ({{ $ket }}) *"
                                       class="sr-only">
                            </label>

                            {{-- Tombol Pratinjau & Reset (muncul otomatis jika berkas valid) --}}
                            <div class="hidden items-center gap-2" data-aksi-file>
                                <button type="button" data-btn-pratinjau
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold bg-[#EAF2EC] text-[#1B4332] hover:bg-[#1B4332] hover:text-white px-3.5 py-1.5 rounded-full transition">
                                    <i class="bi bi-eye"></i> Pratinjau
                                </button>
                                <button type="button" data-btn-reset
                                        class="inline-flex items-center gap-1 text-xs text-red-600 hover:bg-red-50 px-2.5 py-1.5 rounded-full transition"
                                        title="Hapus & pilih ulang berkas">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Area Pratinjau Inline (expand saat tombol Pratinjau diklik) --}}
                        <div class="hidden mt-3 pt-3 border-t border-[#E1DCC9]" data-panel-pratinjau>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold text-[#1B4332]">Pratinjau Berkas Sebelum Dikirim</span>
                                <button type="button" data-tutup-pratinjau class="text-xs text-[#5C6B62] hover:text-[#14231C]">Tutup pratinjau</button>
                            </div>
                            <div class="rounded-lg overflow-hidden border border-[#E1DCC9] bg-[#FAF9F4] flex justify-center" data-konten-pratinjau></div>
                        </div>

                        <p class="hidden text-xs text-red-600 mt-2" data-galat-file></p>
                        @error($field) <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('user.surat-solar.index') }}" class="text-sm text-[#5C6B62] px-4 py-2.5">Batal</a>
            <button type="submit" class="flex items-center gap-2 bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-6 py-2.5 rounded-full transition">
                <i class="bi bi-send"></i><span>Kirim Pengajuan</span>
            </button>
        </div>
    </form>

    @include('layouts.partials.konfirmasi')

    <script>
        document.querySelectorAll('[data-berkas-box]').forEach(function (box) {
            const inp = box.querySelector('input[data-berkas-solar]');
            const ikon = box.querySelector('[data-ikon-file]');
            const labelSpan = box.querySelector('[data-nama-file]');
            const infoSpan = box.querySelector('[data-info-file]');
            const aksiWrap = box.querySelector('[data-aksi-file]');
            const btnPratinjau = box.querySelector('[data-btn-pratinjau]');
            const btnReset = box.querySelector('[data-btn-reset]');
            const panelPratinjau = box.querySelector('[data-panel-pratinjau]');
            const kontenPratinjau = box.querySelector('[data-konten-pratinjau]');
            const btnTutup = box.querySelector('[data-tutup-pratinjau]');
            const galat = box.querySelector('[data-galat-file]');
            let objectUrl = null;

            const resetBerkas = function () {
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                inp.value = '';
                ikon.className = 'bi bi-cloud-arrow-up text-xl text-[#5C6B62]';
                labelSpan.textContent = inp.dataset.labelAwal;
                labelSpan.classList.remove('font-medium', 'text-[#14231C]');
                infoSpan.classList.add('hidden');
                aksiWrap.classList.add('hidden');
                aksiWrap.classList.remove('flex');
                panelPratinjau.classList.add('hidden');
                kontenPratinjau.innerHTML = '';
            };

            inp.addEventListener('change', function () {
                galat.classList.add('hidden');
                const f = inp.files[0];
                if (!f) return;

                const ekstensiDiizinkan = inp.accept.split(',').map(e => e.trim().toLowerCase());
                const ext = '.' + f.name.split('.').pop().toLowerCase();

                if (!ekstensiDiizinkan.includes(ext)) {
                    resetBerkas();
                    galat.textContent = 'Format file tidak sesuai (' + ext + '). Harap unggah ulang sesuai format yang diminta.';
                    galat.classList.remove('hidden');
                    return;
                }

                if (f.size > 2 * 1024 * 1024) {
                    resetBerkas();
                    galat.textContent = 'Ukuran file ' + (f.size / 1048576).toFixed(1) + ' MB melebihi batas maksimal 2 MB. Silakan pilih ulang file yang lebih kecil.';
                    galat.classList.remove('hidden');
                    return;
                }

                if (objectUrl) URL.revokeObjectURL(objectUrl);
                objectUrl = URL.createObjectURL(f);

                ikon.className = 'bi bi-check-circle-fill text-xl text-[#2D6A4F]';
                labelSpan.textContent = f.name;
                labelSpan.classList.add('font-medium', 'text-[#14231C]');
                infoSpan.textContent = 'Valid · ' + (f.size / 1024).toFixed(0) + ' KB · Siap dikirim';
                infoSpan.classList.remove('hidden');

                aksiWrap.classList.remove('hidden');
                aksiWrap.classList.add('flex');

                kontenPratinjau.innerHTML = f.type === 'application/pdf'
                    ? '<embed src="' + objectUrl + '" type="application/pdf" class="w-full h-80">'
                    : '<img src="' + objectUrl + '" alt="Pratinjau Berkas" class="max-h-80 w-auto object-contain">';
            });

            btnPratinjau.addEventListener('click', function () {
                panelPratinjau.classList.toggle('hidden');
            });

            btnTutup.addEventListener('click', function () {
                panelPratinjau.classList.add('hidden');
            });

            btnReset.addEventListener('click', function () {
                resetBerkas();
            });
        });
    </script>

@endsection