@extends('layouts.public')

@section('title', 'Galeri Foto - UPTD Pelayanan Pertanian Warungkondang')

@section('content')

    @php
        /*
        |--------------------------------------------------------------------------
        | DOKUMENTASI KEGIATAN PETANI (13 foto)
        |--------------------------------------------------------------------------
        */
        $kegiatanPetani = [
            [
                'file'      => 'galeri/kegiatan_petani/1.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Penanaman Cabai di Lahan Bedengan',
                'deskripsi' => 'Petani melakukan penanaman komoditas cabai pada bedengan lahan hortikultura di wilayah Kecamatan Warungkondang.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/2.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Panen Sayuran Bayam Segar',
                'deskripsi' => 'Kegiatan pemanenan sayuran bayam hasil budi daya hortikultura petani lokal untuk memenuhi pasokan pasar.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/3.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Panen Padi di Lahan Sawah',
                'deskripsi' => 'Petani memanen tanaman padi yang telah memasuki masa panen raya di areal persawahan Warungkondang.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/4.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Perontokan Gabah Padi',
                'deskripsi' => 'Proses perontokan (memisahkan bulir gabah dari malai/batang padi) pascapanen di areal persawahan.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/5.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Pengolahan Tanah & Membajak Sawah',
                'deskripsi' => 'Kegiatan pembajakan dan pelumpuran lahan sawah sebagai tahap persiapan sebelum masa tanam padi.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/6.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Panen Komoditas Jagung',
                'deskripsi' => 'Pemanenan tongkol jagung oleh petani sebagai salah satu komoditas pangan unggulan di Kecamatan Warungkondang.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/7.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Pengangkutan Hasil Panen Padi',
                'deskripsi' => 'Petani mengangkut karung gabah hasil panen dari petak sawah menuju tempat penjemuran dan penggilingan.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/8.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Pemantauan & Pengecekan Kondisi Lahan',
                'deskripsi' => 'Pengecekan rutin kondisi kesuburan tanah, pengairan, serta perkembangan tanaman di lahan pertanian.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/9.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Pindah Tanam (Transplanting) Bibit Cabai',
                'deskripsi' => 'Pemindahan bibit cabai siap tanam dari media persemaian ke lubang tanam di lahan bedengan.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/10.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Tanam Pindah Bibit Padi (Tandur)',
                'deskripsi' => 'Proses penanaman bibit padi muda dari persemaian ke lahan sawah yang telah siap tanam.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/11.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Pemupukan Tanaman Pertanian',
                'deskripsi' => 'Aplikasi pemberian pupuk berimbang sesuai dosis anjuran untuk mendukung pertumbuhan vegetatif dan generatif tanaman.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/12.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Penyemprotan Pengendalian OPT & Nutrisi Daun',
                'deskripsi' => 'Penyemprotan larutan pengendali Organisme Pengganggu Tumbuhan (OPT) dan pupuk daun untuk menjaga kesehatan tanaman padi.',
            ],
            [
                'file'      => 'galeri/kegiatan_petani/13.jpg',
                'slug'      => 'petani',
                'kategori'  => 'Kegiatan Petani',
                'judul'     => 'Pemeriksaan Pertumbuhan Bibit Tomat',
                'deskripsi' => 'Pengecekan kesehatan dan kesiapan bibit tomat sebelum dilakukan pemindahan tanam ke lahan budi daya.',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | DOKUMENTASI KEGIATAN PENYULUH (12 foto)
        |--------------------------------------------------------------------------
        */
        $kegiatanPenyuluh = [
            [
                'file'      => 'galeri/kegiatan_penyuluh/1.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Penyemprotan Nutrisi & Pengendalian OPT Bawang Daun',
                'deskripsi' => 'Pendampingan aplikasi penyemprotan pupuk daun dan pengendalian hama/penyakit pada tanaman bawang daun.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/2.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Sosialisasi & Penyuluhan Pratanam',
                'deskripsi' => 'Penyuluh Pertanian Lapangan (PPL) memberikan arahan teknis persiapan lahan, pemilihan benih unggul, dan jadwal tanam kepada petani.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/3.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Pendampingan Penanaman Stroberi (Arben)',
                'deskripsi' => 'Kegiatan penanaman bibit stroberi (arben) sebagai komoditas hortikultura dataran menengah-tinggi.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/4.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Pembibitan Tomat dalam Media Polibag (Polybag)',
                'deskripsi' => 'Pemeliharaan bibit tomat dalam polibag persemaian agar perakaran kuat sebelum dipindahtanamkan ke lahan.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/5.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Panen Komoditas Bengkuang',
                'deskripsi' => 'Pendampingan pemanenan umbi bengkuang hasil budi daya petani binaan di wilayah Kecamatan Warungkondang.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/6.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Penanaman Bibit Pohon Jati (Konservasi Lahan)',
                'deskripsi' => 'Penanaman bibit pohon jati sebagai upaya penghijauan, konservasi tanah dan air, serta penguatan agroforestri.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/7.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Sanitasi & Pembersihan Lahan Budi Daya',
                'deskripsi' => 'Pembersihan gulma dan sisa tanaman sebelum pengolahan tanah untuk menekan sumber serangan hama dan penyakit.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/8.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Panen Komoditas Buah Pisang',
                'deskripsi' => 'Kegiatan panen tandan buah pisang bersama petani sebagai bagian dari pengembangan komoditas buah lokal.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/9.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Panen Singkong (Ubi Kayu)',
                'deskripsi' => 'Pemanenan umbi singkong (ubi kayu) pada lahan tanaman pangan binaan penyuluh pertanian.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/10.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Panen Buah Semangka',
                'deskripsi' => 'Pendampingan panen buah semangka hasil budi daya hortikultura musim kemarau di lahan petani.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/11.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Panen Raya Jagung Binaan PPL',
                'deskripsi' => 'Penyuluh lapangan mendampingi petani saat pemanenan komoditas jagung untuk mengevaluasi produktivitas hasil.',
            ],
            [
                'file'      => 'galeri/kegiatan_penyuluh/12.jpg',
                'slug'      => 'penyuluh',
                'kategori'  => 'Kegiatan Penyuluh',
                'judul'     => 'Pemeliharaan & Penyiangan Lahan Jagung',
                'deskripsi' => 'Kegiatan pemeliharaan tanaman jagung meliputi penyiangan gulma, pembumbunan, dan pengamatan kesehatan tanaman.',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | DOKUMENTASI KEGIATAN KANTOR (14 foto)
        |--------------------------------------------------------------------------
        */
        $kegiatanKantor = [
            [
                'file'      => 'galeri/kegiatan_kantor/1.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Musyawarah & Rembuk Tani Bersama Poktan',
                'deskripsi' => 'Musyawarah koordinasi antara petugas UPTD Pelayanan Pertanian Warungkondang dengan pengurus Kelompok Tani membahas rencana tanam dan kebutuhan sarana produksi.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/2.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Penanaman Bibit Durian Bersama Poktan Mekar Tani',
                'deskripsi' => 'Kegiatan penanaman bibit durian unggul bersama Kelompok Tani Mekar Tani dalam rangka pengembangan komoditas buah lokal bernilai ekonomi tinggi.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/3.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Upacara Peringatan Hari Krida Pertanian',
                'deskripsi' => 'Jajaran pegawai dan penyuluh UPTD Pelayanan Pertanian Warungkondang mengikuti upacara peringatan Hari Krida Pertanian (21 Juni) sebagai bentuk dedikasi bagi kemajuan sektor pertanian.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/4.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Apel Pagi Pegawai UPTD Warungkondang (14 Oktober 2024)',
                'deskripsi' => 'Pelaksanaan apel pagi rutin pada Senin, 14 Oktober 2024 di halaman kantor UPTD untuk menegakkan disiplin serta menyelaraskan agenda pelayanan lapangan.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/5.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Gerakan Gotong Royong (Gorol) Desa Sukawangi & Sukamulya',
                'deskripsi' => 'Kegiatan gotong royong bersama masyarakat dan kelompok tani dalam pembersihan saluran irigasi serta lingkungan pertanian di Desa Sukawangi dan Desa Sukamulya.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/6.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Pembinaan & Evaluasi Kinerja Pegawai UPTD',
                'deskripsi' => 'Kegiatan pembinaan internal bagi aparatur dan penyuluh pertanian lapangan guna meningkatkan kualitas pelayanan administrasi maupun pendampingan petani.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/7.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Gerakan Penanaman Padi Subur',
                'deskripsi' => 'Kegiatan penanaman padi bersama sebagai upaya percepatan masa tanam dan peningkatan produktivitas pangan di wilayah Kecamatan Warungkondang.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/8.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Gerakan Pengendalian OPT & Panen Wilayah Warungkondang',
                'deskripsi' => 'Aksi pengendalian Organisme Pengganggu Tumbuhan (OPT) terpadu serta pendampingan panen padi di lahan pertanian Kecamatan Warungkondang.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/9.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Arahan Pimpinan pada Apel Pagi (14 Oktober 2024)',
                'deskripsi' => 'Penyampaian arahan dan evaluasi program kerja mingguan kepada seluruh staf dan penyuluh pada apel pagi Senin, 14 Oktober 2024.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/10.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Pengecekan Lahan Pertanian Bersama Bupati Cianjur',
                'deskripsi' => 'Peninjauan langsung kondisi lahan pertanian dan saluran irigasi bersama Bupati Cianjur H. Herman Suherman guna memastikan ketahanan pangan daerah.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/11.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Gelar Pangan Murah Hari Jadi Cianjur (HJC)',
                'deskripsi' => 'Partisipasi UPTD dalam kegiatan Gelar Pangan Murah dalam rangka memperingati Hari Jadi Cianjur untuk menjaga stabilitas pasokan dan harga pangan masyarakat.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/12.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Perancangan & Pemasaran Beras Pandanwangi',
                'deskripsi' => 'Koordinasi perancangan strategi pengemasan dan pemasaran beras khas Cianjur (Pandanwangi) bersama pelaku usaha tani untuk memperluas jangkauan pasar.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/13.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Rapat Koordinasi & Halal Bihalal DTPHPKP Kabupaten Cianjur',
                'deskripsi' => 'Rapat koordinasi program kerja sekaligus silaturahmi Halal Bihalal jajaran Dinas Tanaman Pangan, Hortikultura, Perkebunan dan Ketahanan Pangan (DTPHPKP) Kabupaten Cianjur.',
            ],
            [
                'file'      => 'galeri/kegiatan_kantor/14.jpg',
                'slug'      => 'kantor',
                'kategori'  => 'Kegiatan Kantor',
                'judul'     => 'Penanaman Bibit Durian Bersama Poktan Mukti Rahayu',
                'deskripsi' => 'Penanaman bibit pohon durian bersama Kelompok Tani Mukti Rahayu untuk pemanfaatan lahan pekarangan dan kebun produktif petani.',
            ],
        ];

      $semua = collect(array_merge($kegiatanPetani, $kegiatanPenyuluh, $kegiatanKantor))->map(fn ($f) => [
            'src'       => asset('storage/' . $f['file']),
            'slug'      => $f['slug'],
            'kategori'  => $f['kategori'],
            'judul'     => $f['judul'],
            'deskripsi' => $f['deskripsi'],
            'tanggal'   => null,
        ]);

        if (isset($data) && count($data) > 0) {
            $semua = $semua->concat(
                collect($data)->filter(fn ($i) => $i->file_path)->map(fn ($i) => [
                    'src'       => asset('storage/' . $i->file_path),
                    'slug'      => 'kantor',
                    'kategori'  => 'Kegiatan Kantor',
                    'judul'     => $i->judul,
                    'deskripsi' => $i->deskripsi ?? null,
                    'tanggal'   => $i->tanggal ? \Carbon\Carbon::parse($i->tanggal)->translatedFormat('d F Y') : null,
                ])
            )->values();
        }

        $jmlTotal    = $semua->count();
        $jmlPetani   = $semua->where('slug', 'petani')->count();
        $jmlPenyuluh = $semua->where('slug', 'penyuluh')->count();
        $jmlKantor   = $semua->where('slug', 'kantor')->count();
    @endphp

    {{-- Header --}}
    <div class="mb-6">
        <p class="text-[#2D6A4F] font-semibold text-sm mb-2 flex items-center gap-2">
            <i class="bi bi-images"></i> DOKUMENTASI LAPANGAN
        </p>
        <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
                <h1 class="font-serif text-3xl text-[#1B4332] mb-1">Galeri Foto Kegiatan</h1>
                <p class="text-sm text-[#5C6B62] max-w-2xl">
                    Potret aktivitas budi daya petani, pendampingan penyuluh lapangan (PPL), dan pelayanan kantor UPTD Pertanian Kecamatan Warungkondang.
                </p>
            </div>
        </div>
    </div>

    {{-- Tombol Filter 3 Kategori --}}
    <div class="flex flex-wrap items-center gap-2.5 mb-8" role="group" aria-label="Filter kategori galeri foto">
        <button type="button" data-filter="semua"
                class="galeri-tab inline-flex items-center gap-2 text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-full border border-[#1B4332] bg-[#1B4332] text-white transition">
            <i class="bi bi-grid-fill"></i>
            <span>Semua Foto</span>
            <span class="tab-badge text-[11px] rounded-full bg-white/20 text-white px-2 py-0.5">{{ $jmlTotal }}</span>
        </button>

        <button type="button" data-filter="petani"
                class="galeri-tab inline-flex items-center gap-2 text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-full border border-[#E1DCC9] bg-white text-[#5C6B62] hover:border-[#2D6A4F] transition">
            <i class="bi bi-person-workspace"></i>
            <span>Kegiatan Petani</span>
            <span class="tab-badge text-[11px] rounded-full bg-[#F5F3EC] text-[#5C6B62] px-2 py-0.5">{{ $jmlPetani }}</span>
        </button>

        <button type="button" data-filter="penyuluh"
                class="galeri-tab inline-flex items-center gap-2 text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-full border border-[#E1DCC9] bg-white text-[#5C6B62] hover:border-[#2D6A4F] transition">
            <i class="bi bi-people-fill"></i>
            <span>Kegiatan Penyuluh</span>
            <span class="tab-badge text-[11px] rounded-full bg-[#F5F3EC] text-[#5C6B62] px-2 py-0.5">{{ $jmlPenyuluh }}</span>
        </button>

        <button type="button" data-filter="kantor"
                class="galeri-tab inline-flex items-center gap-2 text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-full border border-[#E1DCC9] bg-white text-[#5C6B62] hover:border-[#2D6A4F] transition">
            <i class="bi bi-building"></i>
            <span>Kegiatan Kantor</span>
            <span class="tab-badge text-[11px] rounded-full bg-[#F5F3EC] text-[#5C6B62] px-2 py-0.5">{{ $jmlKantor }}</span>
        </button>
    </div>

    {{-- Masonry grid --}}
    <div id="galeri-grid" class="columns-2 md:columns-3 lg:columns-4 gap-4">
        @foreach ($semua as $i => $item)
            <button type="button"
                    data-item="{{ $i }}"
                    data-kategori="{{ $item['slug'] }}"
                    onclick="bukaLightbox({{ $i }})"
                    class="galeri-card group relative block w-full mb-4 break-inside-avoid overflow-hidden rounded-2xl bg-[#E1DCC9] border border-[#E1DCC9] text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2D6A4F]">

                <img src="{{ $item['src'] }}"
                     alt="{{ $item['judul'] }}"
                     loading="lazy"
                     onerror="this.closest('[data-item]').remove()"
                     class="w-full h-auto block transition-transform duration-500 group-hover:scale-105">

                {{-- Overlay saat hover --}}
                <div class="absolute inset-0 bg-gradient-to-t from-[#14231C]/90 via-[#14231C]/25 to-transparent opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-[#E9C85A] mb-0.5">{{ $item['kategori'] }}</span>
                    <p class="text-white text-sm font-semibold leading-snug">{{ $item['judul'] }}</p>
                    @if ($item['deskripsi'])
                        <p class="text-white/80 text-xs mt-1 line-clamp-2">{{ $item['deskripsi'] }}</p>
                    @endif
                    <span class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 text-[#1B4332] flex items-center justify-center text-sm">
                        <i class="bi bi-arrows-fullscreen"></i>
                    </span>
                </div>
            </button>
        @endforeach
    </div>

    {{-- Pesan Jika Kategori Belum Ada Foto (misalnya Kegiatan Kantor) --}}
    <div id="galeri-kosong" class="hidden bg-white border border-[#E1DCC9] rounded-3xl px-6 py-16 text-center">
        <span class="w-14 h-14 mx-auto rounded-2xl bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-2xl">
            <i class="bi bi-camera"></i>
        </span>
        <p class="font-semibold text-[#14231C] mt-4">Dokumentasi kategori ini sedang disiapkan</p>
        <p class="text-sm text-[#5C6B62] mt-1">Foto kegiatan kantor dan pelayanan administrasi UPTD akan segera ditambahkan.</p>
    </div>

    {{-- Lightbox --}}
    <div id="lightbox" class="hidden fixed inset-0 z-[60] bg-[#0B1511]/95 flex items-center justify-center p-4" onclick="if(event.target===this) tutupLightbox()">

        <button type="button" onclick="tutupLightbox()" aria-label="Tutup"
                class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg transition">
            <i class="bi bi-x-lg"></i>
        </button>

        <button type="button" onclick="geser(-1)" aria-label="Sebelumnya"
                class="absolute left-3 md:left-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg transition">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button type="button" onclick="geser(1)" aria-label="Berikutnya"
                class="absolute right-3 md:right-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg transition">
            <i class="bi bi-chevron-right"></i>
        </button>

        <figure class="max-w-4xl w-full">
            <img id="lb-img" src="" alt="" class="mx-auto max-h-[70vh] w-auto max-w-full rounded-xl object-contain">
            <figcaption class="mt-4 text-center px-12">
                <p id="lb-kategori" class="text-[#E9C85A] text-xs font-semibold uppercase tracking-wider mb-1"></p>
                <p id="lb-judul" class="text-white font-semibold text-lg"></p>
                <p id="lb-deskripsi" class="text-white/75 text-sm mt-1 max-w-2xl mx-auto"></p>
                <p id="lb-meta" class="text-white/50 text-xs mt-2"></p>
            </figcaption>
        </figure>
    </div>

    <script>
        const fotoGaleri = @json($semua);
        let idxAktif = 0;

        const lb = document.getElementById('lightbox');

        function tampilkan() {
            const f = fotoGaleri[idxAktif];
            document.getElementById('lb-img').src = f.src;
            document.getElementById('lb-img').alt = f.judul;
            document.getElementById('lb-kategori').textContent = f.kategori ?? '';
            document.getElementById('lb-judul').textContent = f.judul;
            document.getElementById('lb-deskripsi').textContent = f.deskripsi ?? '';
            document.getElementById('lb-meta').textContent =
                (f.tanggal ? f.tanggal + ' · ' : '') + (idxAktif + 1) + ' / ' + fotoGaleri.length;
        }

        function bukaLightbox(i) {
            idxAktif = i;
            tampilkan();
            lb.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function tutupLightbox() {
            lb.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function geser(arah) {
            idxAktif = (idxAktif + arah + fotoGaleri.length) % fotoGaleri.length;
            tampilkan();
        }

        document.addEventListener('keydown', (e) => {
            if (lb.classList.contains('hidden')) return;
            if (e.key === 'Escape') tutupLightbox();
            if (e.key === 'ArrowLeft') geser(-1);
            if (e.key === 'ArrowRight') geser(1);
        });

        // Filter 3 Kategori
        const tabs = document.querySelectorAll('.galeri-tab');
        const cards = document.querySelectorAll('.galeri-card');
        const grid = document.getElementById('galeri-grid');
        const kosong = document.getElementById('galeri-kosong');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.filter;

                tabs.forEach((t) => {
                    const aktif = t === tab;
                    t.classList.toggle('bg-[#1B4332]', aktif);
                    t.classList.toggle('text-white', aktif);
                    t.classList.toggle('border-[#1B4332]', aktif);
                    t.classList.toggle('bg-white', !aktif);
                    t.classList.toggle('text-[#5C6B62]', !aktif);
                    t.classList.toggle('border-[#E1DCC9]', !aktif);

                    const badge = t.querySelector('.tab-badge');
                    if (badge) {
                        badge.classList.toggle('bg-white/20', aktif);
                        badge.classList.toggle('text-white', aktif);
                        badge.classList.toggle('bg-[#F5F3EC]', !aktif);
                        badge.classList.toggle('text-[#5C6B62]', !aktif);
                    }
                });

                let terlihat = 0;
                cards.forEach((card) => {
                    const cocok = target === 'semua' || card.dataset.kategori === target;
                    card.classList.toggle('hidden', !cocok);
                    if (cocok) terlihat++;
                });

                grid.classList.toggle('hidden', terlihat === 0);
                kosong.classList.toggle('hidden', terlihat > 0);
            });
        });
    </script>

@endsection