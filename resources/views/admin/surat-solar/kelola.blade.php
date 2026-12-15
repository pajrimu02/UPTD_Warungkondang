@extends('layouts.admin')

@section('title', 'Kelola Pengajuan Solar')

@section('content')

    @php
        $s = $suratSolar;
        $spkColor = match ($s->spk_label) {
            'layak' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'perlu_ditinjau' => 'bg-amber-50 text-amber-700 border-amber-200',
            'tidak_layak' => 'bg-red-50 text-red-700 border-red-200',
            default => 'bg-[#F5F3EC] text-[#5C6B62] border-[#E1DCC9]',
        };
        $spkText = match ($s->spk_label) {
            'layak' => 'Layak Diproses',
            'perlu_ditinjau' => 'Perlu Ditinjau Admin',
            'tidak_layak' => 'Tidak Layak (Skor Rendah)',
            default => 'Belum dinilai',
        };
        $langkah = [
            ['Disetujui & nomor surat terbit', $s->nomor_surat ? $s->disetujui_at : null],
            ['Dikirim ke Kasubbag TU untuk tanda tangan', $s->ttd_dikirim_at],
            ['Ditandatangani Kasubbag TU, scan diterima admin', $s->ttd_kembali_at],
            ['Dikirim ke petani (status Diterima)', $s->diserahkan_at],
        ];
        $input = 'w-full rounded-lg border border-[#E1DCC9] px-3 py-2 text-sm focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/20';
        $nilaiProses = $s->diserahkan_at ? 'diterima' : 'diproses';
        $tahapTerbuka = in_array($s->status, ['diproses', 'diterima'], true) && $s->nomor_surat && ! blank($s->alokasi_volume);
    @endphp

    <x-tombol-kembali :href="route('admin.surat-solar.index')" />

    <div class="flex items-center justify-between gap-3 flex-wrap mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-[#1B4332]">Kelola Pengajuan</h1>
            <p class="text-sm text-[#5C6B62]">{{ $s->nama_pemohon ?? $s->user->name }} · {{ $s->usulan_volume_konsumsi }} L/{{ str_replace('_', ' ', $s->volume_periode) }}</p>
        </div>
        <a href="{{ route('admin.surat-solar.show', $s) }}" class="text-sm border border-[#E1DCC9] text-[#1B4332] rounded-full px-4 py-2 hover:border-[#2D6A4F]">
            <i class="bi bi-eye"></i> Lihat Detail
        </a>
    </div>

    {{-- Notifikasi Berhasil / Error --}}
    @if (session('success'))
        <div class="mb-6 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <i class="bi bi-check-circle-fill text-base mt-0.5"></i>
            <div>
                <p class="font-medium">{{ session('success') }}</p>
                @if ($s->catatan_admin)
                    <p class="text-xs mt-1 text-emerald-900"><strong>Catatan tersimpan:</strong> {{ $s->catatan_admin }}</p>
                @endif
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 flex items-center gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($s->spk_skor !== null)
        @php $rincianSpk = $s->rincianSpk(); @endphp
        <div class="rounded-2xl border px-5 py-4 mb-6 {{ $spkColor }}">
            <div class="flex items-start gap-3">
                <i class="bi bi-cpu text-xl mt-0.5"></i>
                <div class="flex-1">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <p class="font-semibold">Rekomendasi SPK (TOPSIS): {{ $spkText }}</p>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-white/70 border border-current/20">
                            Skor {{ $s->spk_skor }}/100
                        </span>
                    </div>

                    @if (! empty($rincianSpk['alasan']))
                        <ul class="mt-2 space-y-1 text-sm list-disc ml-5">
                            @foreach ($rincianSpk['alasan'] as $poin)
                                <li>{{ $poin }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm mt-1 opacity-90">Seluruh kriteria administrasi, kapasitas mesin, dan kepatuhan kuota terpenuhi.</p>
                    @endif

                    <details class="mt-3 text-xs">
                        <summary class="cursor-pointer font-medium opacity-85 hover:opacity-100">Lihat rincian nilai kriteria SAW (C1–C4)</summary>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mt-2">
                            @foreach ($rincianSpk['kriteria'] as $k)
                                <div class="bg-white/75 rounded-lg px-2.5 py-1.5 border border-current/15">
                                    <p class="opacity-75">{{ $k['kode'] }} · {{ $k['nama'] }}</p>
                                    <p class="font-semibold text-sm">{{ $k['nilai'] }} / 100</p>
                                </div>
                            @endforeach
                        </div>
                    </details>
                </div>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc ml-4 space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            {{-- 1. Keputusan --}}
            <div class="bg-white border border-[#E1DCC9] rounded-2xl p-6">
                <div class="flex items-center justify-between gap-2 flex-wrap mb-4">
                    <h3 class="font-semibold text-[#1B4332]">1. Keputusan & Data Surat</h3>
                    @include('admin._badge', ['status' => $s->status])
                </div>

                <form id="form-keputusan-solar" method="POST" action="{{ route('admin.surat-solar.update', $s) }}" class="space-y-4">
                    @csrf @method('PUT')

                    <div>
                        <label class="block text-sm mb-1">Nomor Surat</label>
                        @if ($s->nomor_surat)
                            <div class="{{ $input }} bg-[#F5F3EC] text-[#1B4332] font-medium">{{ $s->nomor_surat }}</div>
                        @else
                            <div class="{{ $input }} border-dashed text-[#8C9086] italic">Dibuat otomatis saat tombol "Proses" diklik</div>
                        @endif
                    </div>

                    <div class="rounded-xl bg-[#F5F3EC] p-4 space-y-4">
                        <p class="text-sm font-medium text-[#1B4332]">Hasil verifikasi
                            <span class="font-normal text-[#5C6B62]">· terisi otomatis, ubah hanya jika perlu</span>
                        </p>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm mb-1">Alokasi Volume (Liter per Minggu) *</label>
                                <input type="number" step="0.01" min="0.01" required name="alokasi_volume"
                                       value="{{ old('alokasi_volume', $s->alokasi_volume ?? $isian['alokasi_volume']) }}" class="{{ $input }} bg-white">
                            </div>
                            <div>
                                <label class="block text-sm mb-1">Berlaku Sampai *</label>
                                <input type="date" required name="berlaku_sampai"
                                       value="{{ old('berlaku_sampai', $s->berlaku_sampai?->format('Y-m-d') ?? $isian['berlaku_sampai']) }}" class="{{ $input }} bg-white">
                            </div>
                            <div>
                                <label class="block text-sm mb-1">Tempat Pengambilan *</label>
                                <input type="text" required name="tempat_pengambilan"
                                       value="{{ old('tempat_pengambilan', $s->tempat_pengambilan ?? $isian['tempat_pengambilan']) }}" class="{{ $input }} bg-white">
                            </div>
                            <div>
                                <label class="block text-sm mb-1">Nomor Penyalur *</label>
                                <input type="text" required name="nomor_penyalur"
                                       value="{{ old('nomor_penyalur', $s->nomor_penyalur ?? $isian['nomor_penyalur']) }}" class="{{ $input }} bg-white">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm mb-1">Alamat Penyalur *</label>
                                <input type="text" required name="alamat_penyalur"
                                       value="{{ old('alamat_penyalur', $s->alamat_penyalur ?? $isian['alamat_penyalur']) }}" class="{{ $input }} bg-white">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm mb-1">Alat Pembelian *</label>
                                <input type="text" required name="alat_pembelian"
                                       value="{{ old('alat_pembelian', $s->alat_pembelian ?? $isian['alat_pembelian']) }}" class="{{ $input }} bg-white">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="catatan_admin" class="block text-sm mb-1">
                            Catatan Admin <span class="text-[#5C6B62]">(wajib diisi jika menolak pengajuan, opsional jika diproses)</span>
                        </label>
                        <textarea id="catatan_admin" name="catatan_admin" rows="3"
                                  placeholder="Tulis catatan verifikasi atau alasan penolakan untuk pemohon..."
                                  class="{{ $input }}">{{ old('catatan_admin', $s->catatan_admin) }}</textarea>
                        <p id="err-catatan-tolak" class="hidden text-xs text-red-600 font-medium mt-1">
                            <i class="bi bi-exclamation-circle-fill"></i> Catatan admin wajib diisi sebelum menolak pengajuan.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 flex-wrap pt-1">
                        <button type="submit" name="status" value="{{ $nilaiProses }}"
                                data-judul="Proses & Terbitkan Nomor Surat?"
                                data-konfirmasi="Data hasil verifikasi akan disimpan, nomor surat diterbitkan, dan pengajuan siap diteruskan ke Kasubbag TU untuk tanda tangan."
                                data-tombol="Ya, Proses Pengajuan" data-tipe="normal" data-ikon="bi-check2-circle"
                                class="inline-flex items-center gap-2 bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-6 py-2.5 rounded-full transition">
                            <i class="bi bi-check2-circle"></i>
                            <span>{{ $s->nomor_surat ? 'Simpan & Proses' : 'Proses & Terbitkan Nomor' }}</span>
                        </button>

                        <button type="submit" id="btn-tolak-solar" name="status" value="ditolak" formnovalidate
                                data-judul="Tolak Pengajuan Surat BBM?"
                                data-konfirmasi="Pengajuan akan ditandai Ditolak dan catatan admin akan ditampilkan kepada pemohon."
                                data-tombol="Ya, Tolak Pengajuan" data-tipe="bahaya" data-ikon="bi-x-circle"
                                class="inline-flex items-center gap-2 border border-red-200 text-red-600 hover:bg-red-50 text-sm font-semibold px-5 py-2.5 rounded-full transition">
                            <i class="bi bi-x-circle"></i>
                            <span>Tolak Pengajuan</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- 2. Tanda tangan & pengiriman --}}
            <div class="bg-white border border-[#E1DCC9] rounded-2xl p-6">
                <h3 class="font-semibold text-[#1B4332] mb-1">2. Tanda Tangan & Pengiriman</h3>
                <p class="text-sm text-[#5C6B62] mb-5">Alur: admin → Kasubbag TU (tanda tangan basah, scan) → admin → petani.</p>

                @if (! $tahapTerbuka)
                    <div class="text-sm text-[#8C9086] space-y-1">
                        <p class="italic">Tahap ini belum terbuka. Yang masih kurang:</p>
                        <ul class="list-disc ml-5 text-amber-700">
                            @if (! in_array($s->status, ['diproses', 'diterima'], true)) <li>Status belum "Diproses". Klik tombol Proses di atas untuk melanjutkan</li> @endif
                            @if (! $s->nomor_surat) <li>Nomor surat belum terbit</li> @endif
                            @if (blank($s->alokasi_volume)) <li>Hasil verifikasi belum tersimpan</li> @endif
                        </ul>
                    </div>
                @else
                    <div class="flex flex-wrap gap-3 mb-5">
                        <a href="{{ route('admin.surat-solar.lembar-kerja', $s) }}" target="_blank" class="inline-flex items-center gap-2 border border-[#E1DCC9] text-[#1B4332] text-sm px-4 py-2 rounded-full">
                            <i class="bi bi-file-earmark-pdf"></i> Lihat / Cetak Surat Rekomendasi
                        </a>
                    </div>

                    <ol class="space-y-3 mb-5">
                        @foreach ($langkah as [$teks, $waktu])
                            <li class="flex items-center gap-3 text-sm">
                                <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs shrink-0 {{ $waktu ? 'bg-emerald-100 text-emerald-700' : 'bg-[#F5F3EC] text-[#8C9086]' }}">
                                    <i class="bi {{ $waktu ? 'bi-check-lg' : 'bi-circle' }}"></i>
                                </span>
                                <span class="{{ $waktu ? 'text-[#14231C]' : 'text-[#8C9086]' }}">{{ $teks }}</span>
                                @if ($waktu) <span class="ml-auto text-xs text-[#5C6B62]">{{ $waktu->translatedFormat('d M Y, H:i') }}</span> @endif
                            </li>
                        @endforeach
                    </ol>

                    @if (! $s->ttd_dikirim_at)
                        <form method="POST" action="{{ route('admin.surat-solar.tahap', $s) }}"
                              data-judul="Kirim ke Kasubbag TU?"
                              data-konfirmasi="Surat rekomendasi akan diteruskan ke Kasubbag TU untuk proses tanda tangan basah."
                              data-tombol="Ya, Kirim" data-tipe="normal">
                            @csrf <input type="hidden" name="aksi" value="kirim_ketua">
                            <button type="submit" class="bg-[#1B4332] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition">
                                <i class="bi bi-send"></i> Kirim ke Kasubbag TU
                            </button>
                        </form>

                    @elseif (! $s->ttd_kembali_at)
                        <div class="rounded-xl bg-sky-50 border border-sky-200 px-4 py-3 text-sm text-sky-800 mb-4">
                            <i class="bi bi-hourglass-split"></i> Menunggu Kasubbag TU mengunggah scan surat yang sudah ditandatangani.
                        </div>
                        <p class="text-xs text-[#5C6B62] mb-2">Jika scan diterima dengan cara lain, unggah sendiri:</p>
                        <form method="POST" action="{{ route('admin.surat-solar.upload-surat', $s) }}" enctype="multipart/form-data"
                              data-judul="Unggah Scan Surat Bertanda Tangan?"
                              data-konfirmasi="Pastikan berkas scan surat rekomendasi yang diunggah sudah ditandatangani dan terbaca jelas."
                              data-tombol="Ya, Unggah" data-tipe="normal"
                              class="flex items-center gap-3">
                            @csrf
                            <input type="file" name="file_surat_resmi" required accept=".pdf,.jpg,.jpeg,.png,image/*" class="text-sm flex-1">
                            <button type="submit" class="border border-[#E1DCC9] text-[#1B4332] hover:border-[#2D6A4F] text-sm font-medium px-4 py-2 rounded-full shrink-0">Unggah</button>
                        </form>

                    @elseif (! $s->diserahkan_at)
                        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 mb-4">
                            <i class="bi bi-check-circle"></i> Scan bertanda tangan sudah diterima. Periksa, lalu kirim ke petani.
                            @if ($s->file_surat_resmi)
                                <a href="{{ asset('storage/'.$s->file_surat_resmi) }}" target="_blank" class="underline font-medium ml-1">Lihat scan</a>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('admin.surat-solar.tahap', $s) }}"
                              data-judul="Kirim Surat ke Petani?"
                              data-konfirmasi="Status pengajuan akan berubah menjadi Diterima dan petani dapat langsung mengunduh surat rekomendasi."
                              data-tombol="Ya, Kirim ke Petani" data-tipe="normal">
                            @csrf <input type="hidden" name="aksi" value="serahkan">
                            <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold px-6 py-2.5 rounded-full transition">
                                <i class="bi bi-send-check"></i> Kirim ke Petani
                            </button>
                        </form>
                        <p class="text-xs text-[#5C6B62] mt-2">Setelah dikirim, status berubah menjadi Diterima dan petani bisa mengunduh surat.</p>

                        <details class="mt-4 text-sm">
                            <summary class="cursor-pointer text-[#5C6B62]">Scan kurang jelas? Ganti scan</summary>
                            <form method="POST" action="{{ route('admin.surat-solar.upload-surat', $s) }}" enctype="multipart/form-data"
                                  data-judul="Ganti File Scan Surat?"
                                  data-konfirmasi="File scan lama akan diganti dengan berkas baru yang Anda pilih."
                                  data-tombol="Ya, Ganti Scan" data-tipe="normal"
                                  class="flex items-center gap-3 mt-3">
                                @csrf
                                <input type="file" name="file_surat_resmi" required accept=".pdf,.jpg,.jpeg,.png,image/*" class="text-sm flex-1">
                                <button type="submit" class="border border-[#E1DCC9] text-[#1B4332] hover:border-[#2D6A4F] text-sm font-medium px-4 py-2 rounded-full shrink-0">Ganti</button>
                            </form>
                        </details>

                    @else
                        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                            <i class="bi bi-check-circle-fill"></i> Surat sudah dikirim ke petani pada {{ $s->diserahkan_at->translatedFormat('d M Y, H:i') }}. Petani dapat mengunduhnya di halaman Surat Resmi.
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="bg-white border border-[#E1DCC9] rounded-2xl p-6 h-fit text-sm space-y-3">
            <h3 class="font-semibold text-[#1B4332]">Ringkasan</h3>
            <div><p class="text-[#5C6B62]">Pemohon</p><p class="font-medium">{{ $s->nama_pemohon ?? $s->user->name }}</p></div>
            <div><p class="text-[#5C6B62]">NIK</p><p class="font-medium">{{ $s->nik }}</p></div>
            <div><p class="text-[#5C6B62]">Poktan</p><p class="font-medium">{{ $s->poktan?->nama_kelompok ?? 'Mandiri (tanpa poktan)' }}</p></div>
            <div><p class="text-[#5C6B62]">Status</p>@include('admin._badge', ['status' => $s->status])</div>

            @if ($s->catatan_admin)
                <div class="pt-3 border-t border-[#E1DCC9]">
                    <p class="text-[#5C6B62] mb-1">Catatan Admin</p>
                    <div class="rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-xs text-amber-900 leading-relaxed">
                        {{ $s->catatan_admin }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('form-keputusan-solar');
            const catatan = document.getElementById('catatan_admin');
            const errCatatan = document.getElementById('err-catatan-tolak');

            form.addEventListener('submit', function (e) {
                if (form.dataset.sudahKonfirmasi === '1') return;

                const submitter = e.submitter;
                if (submitter && submitter.value === 'ditolak') {
                    if (!catatan.value.trim()) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        errCatatan.classList.remove('hidden');
                        catatan.classList.add('border-red-500');
                        catatan.focus();
                        return;
                    }
                }

                errCatatan.classList.add('hidden');
                catatan.classList.remove('border-red-500');
            }, true);
        });
    </script>

@endsection