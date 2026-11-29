@extends('layouts.public')

@section('title', 'Edukasi Pertanian - UPTD Pelayanan Pertanian Warungkondang')

@section('content')

    <script>document.documentElement.classList.add('js')</script>
    <style>
        .js .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .7s ease; }
        .js .reveal.in { opacity: 1; transform: none; }
        [data-filter][aria-pressed="true"] { background: #1B4332; color: #fff; border-color: #1B4332; }
        [data-filter][aria-pressed="true"] .count { background: rgba(255,255,255,.2); color: #fff; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        /* Sembunyikan scrollbar horizontal pada tab kategori di HP */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @media (prefers-reduced-motion: reduce) {
            .js .reveal { opacity: 1; transform: none; transition: none; }
        }
    </style>

    @php
        $materiEdukasi = [
            // ================= KATEGORI 1: BUDI DAYA PADI (4 MATERI) =================
            [
                'kategori' => 'Budi Daya Padi',
                'grad' => 'from-[#1B4332] to-[#2D6A4F]',
                'icon' => 'bi-seedling',
                'waktu' => '4 menit baca',
                'judul' => '1. Seleksi Benih Bermutu & Perlakuan Perendaman Air Garam',
                'ringkas' => 'Benih bermutu tinggi menghasilkan perkecambahan serempak, perakaran kuat, serta ketahanan lebih baik terhadap serangan penyakit bawaan benih.',
                'langkah' => [
                    'Pilih benih padi bersertifikat label ungu/biru sesuai kondisi agroklimat dan musim tanam di wilayah Warungkondang.',
                    'Siapkan larutan air garam dapur (20–30 gram garam per 1 liter air) atau uji dengan telur ayam mentah hingga mengapung.',
                    'Masukkan benih ke dalam larutan garam, aduk perlahan, lalu buang benih yang mengapung karena hampa/kurang bernas.',
                    'Bilas benih tenggelam dengan air bersih mengalir, rendam 24 jam, lalu peram 24–36 jam hingga muncul radikula (bakal akar) sepanjang 1–2 mm.',
                ],
                'tips' => 'Kebutuhan benih pada sistem tanam Jajar Legowo hanya sekitar 20–25 kg/ha, jauh lebih hemat dibanding tanam sebar atau tebar banyak batang per lubang.',
            ],
            [
                'kategori' => 'Budi Daya Padi',
                'grad' => 'from-[#1B4332] to-[#2D6A4F]',
                'icon' => 'bi-grid-3x3',
                'waktu' => '5 menit baca',
                'judul' => '2. Sistem Tanam Padi Jajar Legowo 2:1 dan 4:1',
                'ringkas' => 'Sistem tanam jajar legowo memaksimalkan efek tanaman pinggir (border effect), memperlancar sirkulasi udara, dan menaikkan produktivitas gabah hingga 15–20%.',
                'langkah' => [
                    'Pindah tanam bibit muda umur 15–18 hari setelah semai (HSS) dengan menanam 1–2 batang per titik tanam agar anakan produktif tumbuh maksimal.',
                    'Terapkan pola Jajar Legowo 2:1 (jarak antarbaris 20 cm, dalam baris 10 cm, dan lorong kosong 40 cm) untuk mengoptimalkan sinar matahari.',
                    'Gunakan caplak (alat garis tanam) agar barisan lurus sehingga penyiangan gulma dengan landak/gasrok dan pemupukan lebih cepat.',
                    'Lakukan penyulaman tanaman mati maksimal 7 hari setelah tanam (HST) menggunakan bibit dari persemaian yang sama.',
                ],
                'tips' => 'Lorong kosong 40 cm pada jajar legowo memudahkan petani menyemprot hama secara tepat sasaran tanpa merusak rumpun padi.',
            ],
            [
                'kategori' => 'Budi Daya Padi',
                'grad' => 'from-[#1B4332] to-[#2D6A4F]',
                'icon' => 'bi-droplet-half',
                'waktu' => '4 menit baca',
                'judul' => '3. Pengairan Berselang (Intermittent) untuk Hemat Air & Kokohkan Akar',
                'ringkas' => 'Menggenangi sawah terus-menerus membuat akar dangkal, memicu keracunan besi, dan pemborosan air irigasi.',
                'langkah' => [
                    'Pada fase awal tanam (0–10 HST), pertahankan tinggi air macak-macak (1–2 cm) agar bibit cepat beradaptasi dan tidak terendam.',
                    'Pada fase vegetatif (11–45 HST), lakukan pengairan berselang: genangi 3–4 cm lalu biarkan surut alami hingga permukaan tanah retak rambut sebelum diairi kembali.',
                    'Saat pemupukan susulan, kondisikan sawah macak-macak agar pupuk Urea/NPK langsung meresap ke zona perakaran dan tidak hanyut.',
                    'Keringkan lahan 10–14 hari sebelum panen agar pemasakan gabah serempak dan tanah cukup keras untuk alat panen.',
                ],
                'tips' => 'Pengairan berselang terbukti menghemat penggunaan air irigasi hingga 30% dan menekan populasi hama keong mas serta wereng.',
            ],
            [
                'kategori' => 'Budi Daya Padi',
                'grad' => 'from-[#1B4332] to-[#2D6A4F]',
                'icon' => 'bi-basket2',
                'waktu' => '4 menit baca',
                'judul' => '4. Penentuan Umur Panen Tepat & Penanganan Pascapanen Gabah',
                'ringkas' => 'Panen terlalu muda meningkatkan persentase gabah hijau/kapur, sedangkan panen terlambat menyebabkan kerontokan tinggi di sawah.',
                'langkah' => [
                    'Lakukan panen saat 90–95% bulir gabah pada malai sudah menguning dan daun bendera mulai mengering.',
                    'Gunakan sabit bergerigi tajam atau combine harvester, serta gunakan alas terpal lebar saat perontokan (power thresher) agar susut tercecer minimal.',
                    'Segera jemur gabah di lantai jemur/terpal hingga kadar air mencapai 14% (GKG) dalam waktu maksimal 24 jam setelah panen untuk mencegah gabah kuning/berjamur.',
                    'Simpan gabah kering giling di karung bersih di atas palet kayu agar tidak lembap menyentuh lantai gudang.',
                ],
                'tips' => 'Penanganan pascapanen yang baik menekan kehilangan hasil (losses) dari 10% menjadi di bawah 4%.',
            ],

            // ================= KATEGORI 2: PEMUPUKAN BERIMBANG (4 MATERI) =================
            [
                'kategori' => 'Pemupukan Berimbang',
                'grad' => 'from-[#2D6A4F] to-[#52796F]',
                'icon' => 'bi-flower1',
                'waktu' => '5 menit baca',
                'judul' => '1. Prinsip Pemupukan Berimbang 5 Tepat pada Tanaman Pangan',
                'ringkas' => 'Pemupukan berimbang menyesuaikan pemberian unsur hara makro (N, P, K) dan mikro dengan kebutuhan tanaman serta status kesuburan tanah.',
                'langkah' => [
                    'Tepat Jenis: Pilih kombinasi pupuk tunggal (Urea, ZA) dan pupuk majemuk (NPK Phonska / NPK Formula) sesuai fase pertumbuhan tanaman.',
                    'Tepat Dosis: Ikuti rekomendasi spesifik lokasi Permentan dan hindari pemberian Urea berlebihan yang membuat tanaman rentan rebah.',
                    'Tepat Waktu: Bagi pemberian pupuk menjadi 3 tahap (dasar 0–7 HST, susulan I 21–25 HST, dan susulan II 35–42 HST).',
                    'Tepat Cara & Sasaran: Sebarkan merata di antara barisan tanaman saat air macak-macak dan bersihkan gulma terlebih dahulu agar pupuk tidak dicuri rumput.',
                ],
                'tips' => 'Jangan menebar pupuk saat hujan lebat atau air mengalir keluar petakan sawah karena lebih dari 40% unsur nitrogen akan hanyut terbuang.',
            ],
            [
                'kategori' => 'Pemupukan Berimbang',
                'grad' => 'from-[#2D6A4F] to-[#52796F]',
                'icon' => 'bi-palette',
                'waktu' => '4 menit baca',
                'judul' => '2. Cara Menggunakan Bagan Warna Daun (BWD) untuk Takaran Urea',
                'ringkas' => 'Bagan Warna Daun membantu petani mengetahui kapan tanaman benar-benar membutuhkan tambahan pupuk Nitrogen (Urea) secara akurat.',
                'langkah' => [
                    'Mulai pengamatan BWD pada umur 14 HST dan ulangi setiap 7–10 hari sekali hingga fase keluar malai (primordia).',
                    'Pilih 10 rumpun padi sehat secara acak di dalam petakan, lalu ambil daun teratas yang telah membuka penuh.',
                    'Tempelkan bagian tengah daun pada panel skala warna BWD (skala 2 sampai 5) dengan posisi membelakangi sinar matahari agar tidak silau.',
                    'Jika nilai rata-rata skala BWD di bawah 4 (daun hijau kekuningan), segera berikan pupuk Urea susulan sebanyak 50–75 kg/ha.',
                ],
                'tips' => 'Penggunaan BWD dapat menghemat kebutuhan pupuk Urea hingga 15–20% tanpa menurunkan hasil panen.',
            ],
            [
                'kategori' => 'Pemupukan Berimbang',
                'grad' => 'from-[#2D6A4F] to-[#52796F]',
                'icon' => 'bi-recycle',
                'waktu' => '5 menit baca',
                'judul' => '3. Pembuatan Kompos Jerami & Pupuk Organik Padat Mandiri',
                'ringkas' => 'Mengolah limbah jerami dan kotoran ternak di tingkat Poktan mengurangi ketergantungan pupuk kimia sekaligus memperbaiki struktur tanah.',
                'langkah' => [
                    'Cacah jerami padi atau sisa tanaman menjadi potongan pendek 5–10 cm, lalu campur dengan kotoran ternak matang (perbandingan 3:1).',
                    'Larutkan bioaktivator/dekomposer (EM4 atau Trichoderma) bersama molase/gula merah ke dalam air bersih, lalu siramkan hingga kelembapan 50–60% (dikepal tidak menetes air).',
                    'Tumpuk bahan setinggi 1–1,2 meter dan tutup rapat dengan terpal untuk menjaga suhu fermentasi 45–60°C.',
                    'Lakukan pembalikan tumpukan setiap 7 hari sekali; kompos matang dalam 21–28 hari ditandai warna cokelat kehitaman, remah, dan tidak berbau busuk.',
                ],
                'tips' => 'Aplikasikan kompos matang sebanyak 1–2 ton/ha pada saat pengolahan tanah pertama sebelum bajak kedua.',
            ],
            [
                'kategori' => 'Pemupukan Berimbang',
                'grad' => 'from-[#2D6A4F] to-[#52796F]',
                'icon' => 'bi-droplet',
                'waktu' => '4 menit baca',
                'judul' => '4. Pembuatan Pupuk Organik Cair (POC) dari Limbah Sayuran & Buah',
                'ringkas' => 'Pupuk Organik Cair kaya hormon tumbuh alami dan unsur hara mikro yang cepat diserap melalui stomata daun maupun perakaran.',
                'langkah' => [
                    'Kumpulkan sisa sayuran hijau, kulit buah, atau batang pisang muda, lalu cacah halus dan masukkan ke dalam drum plastik tertutup.',
                    'Tambahkan air cucian beras (leri), air kelapa tua, serta larutan tetes tebu/gula merah dan starter mikroba (EM4).',
                    'Tutup rapat drum dan pasang selang pembuangan gas yang ujungnya dimasukkan ke botol berisi air (fermentasi anaerob).',
                    'Panen POC setelah 14–21 hari (beraroma tape segar), saring ampasnya, lalu encerkan 10–15 ml POC per 1 liter air untuk penyemprotan daun.',
                ],
                'tips' => 'Semprotkan POC pada pagi hari pukul 06.30–09.00 WIB saat mulut daun (stomata) terbuka lebar.',
            ],

            // ================= KATEGORI 3: ALSINTAN & BBM (4 MATERI) =================
            [
                'kategori' => 'Alsintan & BBM',
                'grad' => 'from-[#7A5C12] to-[#B08922]',
                'icon' => 'bi-gear-wide-connected',
                'waktu' => '4 menit baca',
                'judul' => '1. Perawatan Berkala Traktor Roda Dua & Roda Empat',
                'ringkas' => 'Traktor yang dirawat rutin memiliki pembakaran sempurna, tenaga optimal saat membajak lahan berat, serta konsumsi BBM Solar lebih hemat.',
                'langkah' => [
                    'Periksa ketinggian oli mesin dan oli transmisi (gardan) melalui dipstick sebelum menghidupkan mesin setiap pagi.',
                    'Bersihkan saringan udara (air cleaner) tipe basah maupun kering dari debu dan cipratan lumpur setelah selesai mengolah lahan.',
                    'Ganti oli mesin diesel setiap 100–150 jam operasi dan ganti filter bahan bakar solar secara berkala agar injektor tidak tersumbat.',
                    'Periksa kekencangan baut roda besi/bajak rotari serta ketegangan sabuk V-belt agar tenaga mesin tersalur penuh tanpa selip.',
                ],
                'tips' => 'Selalu cuci bersih bagian bawah traktor dari lumpur setelah selesai bekerja untuk mencegah korosi pada poros as dan segel oli.',
            ],
            [
                'kategori' => 'Alsintan & BBM',
                'grad' => 'from-[#7A5C12] to-[#B08922]',
                'icon' => 'bi-water',
                'waktu' => '4 menit baca',
                'judul' => '2. Efisiensi Operasional Pompa Air Irigasi Lahan Pertanian',
                'ringkas' => 'Pemasangan selang dan pancingan air yang tepat mencegah kavitasi pompa serta menghemat literan solar per jam pemompaan.',
                'langkah' => [
                    'Tempatkan mesin pompa pada dudukan yang rata dan sedekat mungkin dengan permukaan sumber air (tinggi hisap maksimal 5–6 meter).',
                    'Pastikan sambungan pipa hisap (suction hose) kedap udara sempurna dan pasang saringan foot valve di ujung hisap agar sampah tidak masuk ke impeller.',
                    'Isi rumah keong pompa dengan air pancingan hingga penuh sebelum menyalakan mesin diesel agar seal mekanis tidak terbakar.',
                    'Atur putaran gas mesin pada kisaran 70–80% bukaan (rpm ekonomis) yang sudah menghasilkan debit air stabil tanpa pemborosan solar.',
                ],
                'tips' => 'Gunakan selang buang berdiameter sesuai ukuran outlet pompa dan hindari tekukan tajam agar hambatan aliran air minimal.',
            ],
            [
                'kategori' => 'Alsintan & BBM',
                'grad' => 'from-[#7A5C12] to-[#B08922]',
                'icon' => 'bi-speedometer2',
                'waktu' => '4 menit baca',
                'judul' => '3. Perawatan Mesin Penggilingan Padi (RMU) & Power Thresher',
                'ringkas' => 'Penyetelan celah rubber roll dan kebersihan saringan RMU menentukan persentase beras kepala (utuh) serta efisiensi daya mesin.',
                'langkah' => [
                    'Periksa kelurusan dan jarak kerenggangan rol karet (rubber roll) pemecah kulit sebelum menggiling agar gabah tidak banyak pecah/menir.',
                    'Bersihkan ruang penyosoh (polisher) dan saringan dedak/sekam setiap selesai menggiling agar aliran udara pendingin lancar.',
                    'Lumasi seluruh bearing/laher poros utama menggunakan gemuk (grease) tahan panas secara rutin.',
                    'Pastikan gabah yang akan digiling sudah kering (kadar air ±14%) karena gabah basah membebani putaran mesin dan memboroskan BBM Solar.',
                ],
                'tips' => 'Catat total jam operasional harian RMU atau thresher di buku log kelompok sebagai dasar perhitungan usulan volume BBM Solar di UPTD.',
            ],
            [
                'kategori' => 'Alsintan & BBM',
                'grad' => 'from-[#7A5C12] to-[#B08922]',
                'icon' => 'bi-fuel-pump',
                'waktu' => '4 menit baca',
                'judul' => '4. Penyimpanan Aman & Penghitungan Kebutuhan BBM Solar Alsintan',
                'ringkas' => 'Kualitas solar yang terjaga dari kontaminasi air dan debu mencegah kerusakan pompa injeksi (bospom) yang mahal.',
                'langkah' => [
                    'Gunakan jerigen standar berbahan HDPE yang bersih, kering, dan tertutup rapat saat membeli solar di SPBU menggunakan surat rekomendasi.',
                    'Simpan jerigen di tempat teduh, berventilasi baik, jauh dari sumber api maupun paparan sinar matahari langsung.',
                    'Gunakan corong bersaringan halus saat menuang solar ke tangki mesin dan sisakan sedikit endapan di dasar jerigen.',
                    'Hitung kebutuhan riil mingguan dengan rumus: Jumlah Unit × Jam Kerja/Hari × Hari Kerja/Minggu × Konsumsi Rata-Rata Mesin (1,2–1,8 L/jam).',
                ],
                'tips' => 'Perhitungan kebutuhan volume yang realistis sesuai spesifikasi daya (PK) dan jam kerja membantu pengajuan surat solar lolos evaluasi kelayakan.',
            ],

            // ================= KATEGORI 4: KESEHATAN TANAH (4 MATERI) =================
            [
                'kategori' => 'Kesehatan Tanah',
                'grad' => 'from-[#1B4332] to-[#40916C]',
                'icon' => 'bi-layers-half',
                'waktu' => '4 menit baca',
                'judul' => '1. Mengatasi Tanah Sawah Masam (pH Rendah) dengan Kapur Dolomit',
                'ringkas' => 'Tanah yang terlalu masam (pH < 5,5) mengikat unsur Fosfor dan Kalium sehingga pupuk yang ditebar tidak dapat diserap akar tanaman.',
                'langkah' => [
                    'Kenali gejala tanah masam: pertumbuhan padi kerdil, ujung daun menguning kemerahan (karat/asem-aseman), dan akar berwarna cokelat kehitaman.',
                    'Ukur keasaman tanah menggunakan kertas lakmus/pH meter tanah pada beberapa titik petakan sawah.',
                    'Taburkan kapur pertanian (Dolomit / Kalsit) sebanyak 1–2 ton/ha secara merata pada saat pengolahan tanah pertama (2 minggu sebelum tanam).',
                    'Aduk kapur bersama tanah saat pembajakan kedua dan biarkan bereaksi menetralkan kemasaman sebelum pupuk kimia diberikan.',
                ],
                'tips' => 'Jangan mencampur kapur Dolomit secara bersamaan dengan pupuk Urea atau ZA karena memicu penguapan gas amonia.',
            ],
            [
                'kategori' => 'Kesehatan Tanah',
                'grad' => 'from-[#1B4332] to-[#40916C]',
                'icon' => 'bi-arrow-repeat',
                'waktu' => '4 menit baca',
                'judul' => '2. Pola Rotasi Tanaman (Padi – Palawija) untuk Memutus Siklus Hama',
                'ringkas' => 'Menanam padi terus-menerus sepanjang tahun (monokultur) menguras unsur hara tertentu dan melestarikan populasi hama endemik.',
                'langkah' => [
                    'Terapkan pola tanam Padi – Padi – Palawija (jagung, kedelai, kacang tanah, atau sayuran) pada musim kemarau saat debit air terbatas.',
                    'Manfaatkan tanaman kacang-kacangan (legum) yang memiliki bintil akar Rhizobium untuk menambat nitrogen bebas dari udara ke dalam tanah.',
                    'Olah ringan sisa brangkasan palawija sebagai pupuk hijau sebelum kembali memasuki musim tanam padi rendengan.',
                    'Koordinasikan jadwal pergiliran tanaman satu hamparan desa melalui musyawarah Kelompok Tani.',
                ],
                'tips' => 'Rotasi dengan tanaman palawija terbukti memutus rantai hidup hama penggerek batang padi dan tikus sawah.',
            ],
            [
                'kategori' => 'Kesehatan Tanah',
                'grad' => 'from-[#1B4332] to-[#40916C]',
                'icon' => 'bi-virus',
                'waktu' => '4 menit baca',
                'judul' => '3. Pemanfaatan Pupuk Hayati & Dekomposer Jerami di Lahan Sawah',
                'ringkas' => 'Mikroba menguntungkan di dalam tanah membantu melarutkan fosfat terikat dan menguraikan bahan organik menjadi hara siap serap.',
                'langkah' => [
                    'Hindari kebiasaan membakar jerami di sawah karena membakar habis nitrogen, sulfur, dan mikroorganisme penyubur tanah.',
                    'Sebarkan jerami secara merata setelah panen, lalu semprotkan larutan dekomposer (Trichoderma sp. atau mikroba selulolitik) saat tanah lembap.',
                    'Benamkan jerami saat pembajakan awal minimal 14–21 hari sebelum tanam agar proses pelapukan selesai sempurna.',
                    'Aplikasikan pupuk hayati penambat N dan pelarut P pada benih atau persemaian untuk memperkuat zona perakaran (rizosfer).',
                ],
                'tips' => 'Setiap 5 ton jerami yang dikembalikan ke sawah mengandung sekitar 40 kg N, 10 kg P, dan 100 kg Kalium alami.',
            ],
            [
                'kategori' => 'Kesehatan Tanah',
                'grad' => 'from-[#1B4332] to-[#40916C]',
                'icon' => 'bi-tsunami',
                'waktu' => '4 menit baca',
                'judul' => '4. Konservasi Lahan Miring & Pengelolaan Saluran Drainase',
                'ringkas' => 'Lahan pertanian berlereng di wilayah perbukitan memerlukan terasering dan saluran pembuangan air agar lapisan tanah subur (top soil) tidak tererosi.',
                'langkah' => [
                    'Buat teras bangku atau guludan mengikuti garis kontur (memotong arah kemiringan lereng) pada lahan tegalan/kebun.',
                    'Tanam rumput penguat teras (seperti rumput gajah/odot atau vetiver) di bibir talud yang sekaligus bermanfaat sebagai pakan ternak.',
                    'Buat saluran pembuangan air (SPA) berlapis batu atau rumput di sisi lahan untuk mencegah longsor saat hujan deras.',
                    'Gunakan mulsa organik sisa tanaman di permukaan bedengan untuk menahan pukulan langsung air hujan.',
                ],
                'tips' => 'Lapisan top soil setebal 20 cm membutuhkan puluhan tahun untuk terbentuk, sehingga pencegahan erosi adalah investasi utama kesuburan lahan.',
            ],

            // ================= KATEGORI 5: PENGENDALIAN HAMA (4 MATERI) =================
            [
                'kategori' => 'Pengendalian Hama',
                'grad' => 'from-[#2D6A4F] to-[#1B4332]',
                'icon' => 'bi-shield-check',
                'waktu' => '5 menit baca',
                'judul' => '1. Prinsip Pengendalian Hama Terpadu (PHT) & Pelestarian Musuh Alami',
                'ringkas' => 'PHT mengutamakan pencegahan, pengamatan rutin, dan pemanfaatan predator alami sebelum memutuskan penyemprotan pestisida.',
                'langkah' => [
                    'Lakukan tanam serempak dalam satu hamparan Kelompok Tani (selisih waktu maksimal 2 minggu) agar sumber makanan hama terputus.',
                    'Lakukan pengamatan ekosistem sawah seminggu sekali pada pagi hari untuk menghitung perbandingan hama dan musuh alami (laba-laba, capung, kumbang macan).',
                    'Gunakan pestisida kimia hanya apabila populasi hama telah melampaui Ambang Batas Ekonomi (ABE) dengan prinsip 6 Tepat.',
                    'Rotasi bahan aktif pestisida pada setiap musim agar hama tidak menjadi kebal (resisten).',
                ],
                'tips' => 'Satu ekor laba-laba serigala di sawah mampu memangsa 5–15 ekor wereng batang cokelat setiap harinya.',
            ],
            [
                'kategori' => 'Pengendalian Hama',
                'grad' => 'from-[#2D6A4F] to-[#1B4332]',
                'icon' => 'bi-flower2',
                'waktu' => '4 menit baca',
                'judul' => '2. Penanaman Tanaman Refugia di Pematang Sawah',
                'ringkas' => 'Tanaman berbunga warna cerah di pematang menyediakan nektar dan tempat berlindung bagi serangga predator dan parasitoid hama padi.',
                'langkah' => [
                    'Pilih jenis tanaman refugia yang mudah tumbuh dan berbunga lebat seperti kenikir, bunga matahari, zinnia (kembang kertas), atau tapak dara.',
                    'Tanam refugia di sepanjang pematang utama sawah 2–3 minggu sebelum tanam padi agar sudah berbunga saat padi mulai tumbuh.',
                    'Hindari menyemprotkan herbisida kimia di pematang yang ditanami refugia; lakukan penyiangan rumput secara mekanis.',
                    'Jaga kelestarian habitat ini sepanjang musim tanam sebagai benteng alami terhadap hama wereng dan penggerek batang.',
                ],
                'tips' => 'Selain menekan serangan hama secara alami, pematang yang ditanami refugia memperindah kawasan pertanian kelompok tani.',
            ],
            [
                'kategori' => 'Pengendalian Hama',
                'grad' => 'from-[#2D6A4F] to-[#1B4332]',
                'icon' => 'bi-bug',
                'waktu' => '5 menit baca',
                'judul' => '3. Pengendalian Terpadu Hama Tikus Sawah & Keong Mas',
                'ringkas' => 'Tikus sawah berkembang biak sangat cepat sehingga pengendalian harus dilakukan serentak sejak awal olah tanah sebelum masa bunting.',
                'langkah' => [
                    'Lakukan gropyokan massal dan sanitasi semak/pematang besar di awal musim tanam bersama seluruh anggota Poktan.',
                    'Pasang Sistem Bubu Perangkap (TBS / Trap Barrier System) pada tanaman perangkap dini atau di jalur migrasi tikus.',
                    'Gunakan pengemposan asap belerang pada lubang aktif tikus dan pasang pagupon/rumah burung hantu (Tyto alba) di area persawahan.',
                    'Untuk keong mas, pasang ajir bambu di genangan air untuk memancing keong bertelur lalu kumpulkan telurnya, serta buat parit kecil di pinggir petakan.',
                ],
                'tips' => 'Sepasang burung hantu Tyto alba mampu memangsa 2–5 ekor tikus sawah setiap malam secara alami tanpa racun.',
            ],
            [
                'kategori' => 'Pengendalian Hama',
                'grad' => 'from-[#2D6A4F] to-[#1B4332]',
                'icon' => 'bi-eyedropper',
                'waktu' => '4 menit baca',
                'judul' => '4. Pembuatan Pestisida Nabati dari Daun Mimba, Sirsak & Lengkuas',
                'ringkas' => 'Pestisida nabati mudah terurai di alam, aman bagi petani dan konsumen, serta efektif mengusir ulat grayak, kutu daun, dan walang sangit.',
                'langkah' => [
                    'Haluskan 1 kg daun mimba (atau campuran daun sirsak, serai, dan lengkuas) dengan 2 liter air bersih.',
                    'Tambahkan 10 gram sabun colek/sabun cair organik sebagai bahan perata dan perekat alami, lalu rendam selama 24 jam.',
                    'Saring ekstrak larutan menggunakan kain halus agar tidak menyumbat nozzle tangki semprot.',
                    'Encerkan 1 liter larutan biang ke dalam 10–15 liter air, lalu semprotkan merata pada bagian bawah daun di sore hari.',
                ],
                'tips' => 'Karena pestisida nabati bekerja sebagai penolak makan (antifeedant) dan mudah terurai sinar UV, aplikasikan pada sore hari pukul 15.30–17.30 WIB.',
            ],

            // ================= KATEGORI 6: HORTIKULTURA (4 MATERI) =================
            [
                'kategori' => 'Hortikultura',
                'grad' => 'from-[#52796F] to-[#2D6A4F]',
                'icon' => 'bi-brightness-high',
                'waktu' => '5 menit baca',
                'judul' => '1. Teknik Pengolahan Bedengan, Mulsa Plastik & Sterilisasi Lahan Cabai',
                'ringkas' => 'Keberhasilan budi daya cabai merah dan cabai rawit sangat ditentukan oleh kesehatan perakaran dan drainase bedengan sejak awal tanam.',
                'langkah' => [
                    'Buat bedengan tinggi 30–40 cm dengan lebar 100–110 cm dan parit drainase dalam 40–50 cm agar akar tidak tergenang hujan.',
                    'Berikan pupuk kandang matang (15–20 ton/ha), kapur Dolomit (1,5 ton/ha), dan pupuk dasar NPK secukupnya, lalu aduk rata dengan tanah bedengan.',
                    'Pasang mulsa plastik hitam perak pada siang hari terik agar mulsa memuai kencang, lalu buat lubang tanam berjarak 50 × 60 cm zig-zag.',
                    'Kocor lubang tanam dengan agen hayati Trichoderma 5–7 hari sebelum pindah tanam untuk mencegah jamur penyebab layu Fusarium.',
                ],
                'tips' => 'Sisi perak mulsa plastik menghadap ke atas untuk memantulkan sinar matahari ke bagian bawah daun sehingga mengusir hama kutu kebul dan thrips.',
            ],
            [
                'kategori' => 'Hortikultura',
                'grad' => 'from-[#52796F] to-[#2D6A4F]',
                'icon' => 'bi-scissors',
                'waktu' => '4 menit baca',
                'judul' => '2. Perempelan Tunas Air & Pemupukan Susulan Fase Generatif Cabai',
                'ringkas' => 'Membuang tunas liar di bawah cabang utama (cabang Y) memfokuskan nutrisi untuk pembentukan bunga lebat dan ukuran buah seragam.',
                'langkah' => [
                    'Lakukan perempelan (wiwil) seluruh tunas air yang tumbuh di ketiak daun di bawah cabang utama (cabang Y) sejak umur 14–30 HST.',
                    'Pasang ajir/lanjaran bambu sedini mungkin agar perakaran tidak rusak tertusuk saat tanaman sudah besar, lalu ikat batang membentuk angka 8.',
                    'Saat memasuki fase pembungaan (35–45 HST), kurangi pupuk tinggi Nitrogen dan tingkatkan unsur Fosfor, Kalium, serta Kalsium.',
                    'Semprotkan pupuk daun berkalsium tinggi secara berkala untuk mencegah kerontokan bunga dan busuk ujung buah.',
                ],
                'tips' => 'Cabai merah dan bawang merah termasuk komoditas strategis yang berhak mendapatkan alokasi pupuk bersubsidi apabila lahannya terdaftar di e-RDKK Poktan.',
            ],
            [
                'kategori' => 'Hortikultura',
                'grad' => 'from-[#52796F] to-[#2D6A4F]',
                'icon' => 'bi-moisture',
                'waktu' => '4 menit baca',
                'judul' => '3. Budi Daya Bawang Merah Tahan Penyakit Layu & Trotol di Musim Hujan',
                'ringkas' => 'Bawang merah membutuhkan sinar matahari penuh serta pengendalian kelembapan daun agar terhindar dari serangan jamur Alternaria (trotol).',
                'langkah' => [
                    'Gunakan umbi bibit bermutu yang telah disimpan 2–3 bulan (masa dormansi selesai), lalu potong ujung umbi 1/4 bagian agar tunas tumbuh serempak.',
                    'Buat saluran parit dalam di antara bedengan (lebar 40–50 cm, dalam 40 cm) untuk mempercepat pembuangan air hujan.',
                    'Lakukan penyiraman siram daun (embrat/sprinkler) segera setelah hujan rintik di siang hari untuk membilas spora jamur yang menempel pada daun.',
                    'Berikan pupuk Kalium tinggi saat umur 25–35 HST untuk memperbesar ukuran dan kepadatan umbi bawang merah.',
                ],
                'tips' => 'Panen bawang merah dilakukan pada umur 60–70 HST saat 70–80% pangkal daun telah rebah dan leher batang terasa lunak.',
            ],
            [
                'kategori' => 'Hortikultura',
                'grad' => 'from-[#52796F] to-[#2D6A4F]',
                'icon' => 'bi-basket',
                'waktu' => '4 menit baca',
                'judul' => '4. Budi Daya Sayuran Daun & Buah Pekarangan (P2L) untuk Gizi Keluarga',
                'ringkas' => 'Pemanfaatan lahan pekarangan melalui polybag atau bedengan mini membantu ketahanan pangan rumah tangga sekaligus menambah pendapatan harian.',
                'langkah' => [
                    'Siapkan media tanam gembur dari campuran tanah top soil, kompos/pupuk kandang matang, dan sekam bakar dengan perbandingan 1 : 1 : 1.',
                    'Pilih sayuran berumur pendek (25–40 hari panen) seperti kangkung, bayam, pakcoy, selada, serta sayuran buah seperti tomat dan terong.',
                    'Lakukan penyemaian benih sayuran berdaun halus di tray semai hingga berdaun sejati 3–4 helai sebelum dipindah ke polybag.',
                    'Siram rutin pagi dan sore hari secukupnya serta berikan pupuk organik cair (POC) setiap 7 hari sekali.',
                ],
                'tips' => 'Kelompok Wanita Tani (KWT) dapat mengelola kebun bibit desa secara bersama untuk memasok bibit sayuran bagi seluruh anggota.',
            ],
        ];

        $koleksi = collect($materiEdukasi);
        $kategoriList = $koleksi->pluck('kategori')->unique()->values();
    @endphp

    <div class="overflow-x-hidden">
        {{-- ================= HERO ================= --}}
        <section class="relative -mt-10 bg-[#1B4332]">
            <div class="relative min-h-[260px] sm:min-h-[320px] md:min-h-[360px] flex items-center overflow-hidden">
                <img src="{{ asset('storage/home/uptd.png') }}" alt="Kantor UPTD Pelayanan Pertanian Warungkondang"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-[#0F1F17]/95 via-[#0F1F17]/80 to-[#0F1F17]/50"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#0F1F17]/75 via-transparent to-transparent"></div>

                <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
                    <nav class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs text-white/75 mb-3 sm:mb-4" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                        <i class="bi bi-chevron-right text-[9px]"></i>
                        <span>Informasi Publik</span>
                        <i class="bi bi-chevron-right text-[9px]"></i>
                        <span class="text-white font-medium">Edukasi Pertanian</span>
                    </nav>
                    <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl text-white leading-tight">Edukasi Pertanian</h1>
                    <p class="mt-2.5 sm:mt-3 text-[#E9C85A] font-medium text-sm sm:text-base md:text-lg leading-snug">
                        24 panduan praktis budi daya, pemupukan berimbang, kesehatan tanah &amp; alsintan
                    </p>
                    <p class="mt-2 text-white/80 text-xs sm:text-sm max-w-xl leading-relaxed">
                        Materi penyuluhan lapangan UPTD Pelayanan Pertanian Warungkondang untuk meningkatkan produktivitas panen dan efisiensi sarana produksi petani.
                    </p>
                </div>
            </div>
        </section>

        {{-- ================= FILTER & PENCARIAN ================= --}}
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-14 reveal">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6 sm:mb-8">
                <div>
                    <p class="text-[#2D6A4F] font-semibold text-xs sm:text-sm mb-1">
                        MATERI PENYULUHAN LENGKAP ({{ $koleksi->count() }} PANDUAN)
                    </p>
                    <h2 class="font-serif text-xl sm:text-2xl md:text-3xl text-[#1B4332] leading-snug">
                        Panduan teknis untuk petani Warungkondang
                    </h2>
                </div>

                <div class="relative w-full md:w-80">
                    <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-[#5C6B62] text-sm"></i>
                    <input id="cari" type="search" placeholder="Cari legowo, urea, traktor, dolomit..." autocomplete="off"
                           class="w-full bg-white border border-[#E1DCC9] rounded-full pl-11 pr-4 py-2.5 text-sm focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/20">
                </div>
            </div>

            {{-- Tab Filter Kategori: Horizontal Scroll di HP, Wrap di Desktop --}}
            <div class="flex items-center gap-2 mb-6 sm:mb-8 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 sm:flex-wrap pb-1"
                 role="group" aria-label="Filter kategori edukasi">
                <button type="button" data-filter="semua" aria-pressed="true"
                        class="shrink-0 inline-flex items-center gap-2 text-xs sm:text-sm font-medium bg-white text-[#5C6B62] border border-[#E1DCC9] rounded-full px-3.5 sm:px-4 py-2 transition hover:border-[#2D6A4F]">
                    Semua Materi <span class="count text-[11px] sm:text-xs rounded-full bg-[#F5F3EC] text-[#5C6B62] px-2 py-0.5">{{ $koleksi->count() }}</span>
                </button>
                @foreach ($kategoriList as $kat)
                    <button type="button" data-filter="{{ strtolower($kat) }}" aria-pressed="false"
                            class="shrink-0 inline-flex items-center gap-2 text-xs sm:text-sm font-medium bg-white text-[#5C6B62] border border-[#E1DCC9] rounded-full px-3.5 sm:px-4 py-2 transition hover:border-[#2D6A4F]">
                        {{ $kat }}
                        <span class="count text-[11px] sm:text-xs rounded-full bg-[#F5F3EC] text-[#5C6B62] px-2 py-0.5">
                            {{ $koleksi->where('kategori', $kat)->count() }}
                        </span>
                    </button>
                @endforeach
            </div>

            {{-- ================= DAFTAR MATERI LENGKAP ================= --}}
            <div id="grid" class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 items-start">
                @foreach ($koleksi as $i => $m)
                    @php
                        $searchText = strtolower($m['kategori'] . ' ' . $m['judul'] . ' ' . $m['ringkas'] . ' ' . implode(' ', $m['langkah']) . ' ' . $m['tips']);
                    @endphp
                    <article data-item data-kategori="{{ strtolower($m['kategori']) }}" data-teks="{{ $searchText }}"
                             class="min-w-0 bg-white border border-[#E1DCC9] rounded-2xl sm:rounded-3xl overflow-hidden shadow-sm hover:border-[#2D6A4F] transition">

                        {{-- Header Kartu --}}
                        <div class="relative bg-gradient-to-r {{ $m['grad'] }} p-4 sm:p-6 text-white overflow-hidden">
                            <i class="bi {{ $m['icon'] }} absolute -right-3 -bottom-3 text-7xl sm:text-8xl text-white/10 pointer-events-none"></i>
                            <div class="relative flex items-center justify-between gap-2 mb-2.5 sm:mb-3">
                                <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wide rounded-full bg-white/15 border border-white/25 px-2.5 sm:px-3 py-0.5 sm:py-1">
                                    {{ $m['kategori'] }}
                                </span>
                                <span class="text-[11px] sm:text-xs text-white/85 inline-flex items-center gap-1 shrink-0">
                                    <i class="bi bi-clock"></i> {{ $m['waktu'] }}
                                </span>
                            </div>
                            <h3 class="relative font-serif text-lg sm:text-xl leading-snug break-words">{{ $m['judul'] }}</h3>
                        </div>

                        {{-- Isi Materi --}}
                        <div class="p-4 sm:p-6">
                            <p class="text-xs sm:text-sm text-[#5C6B62] leading-relaxed">{{ $m['ringkas'] }}</p>

                            <details class="group mt-4 sm:mt-5 border-t border-[#E1DCC9] pt-3.5 sm:pt-4" @if ($i < 2) open @endif>
                                <summary class="flex items-center justify-between gap-2 cursor-pointer select-none text-xs sm:text-sm font-semibold text-[#1B4332] hover:text-[#2D6A4F]">
                                    <span class="inline-flex items-center gap-2">
                                        <i class="bi bi-journal-check text-[#2D6A4F]"></i>
                                        Langkah Praktis &amp; Panduan Lengkap
                                    </span>
                                    <span class="w-7 h-7 shrink-0 rounded-full bg-[#EAF2EC] flex items-center justify-center text-xs transition-transform duration-300 group-open:rotate-180">
                                        <i class="bi bi-chevron-down"></i>
                                    </span>
                                </summary>

                                <div class="mt-3.5 sm:mt-4 space-y-3.5 sm:space-y-4">
                                    <ol class="space-y-2.5">
                                        @foreach ($m['langkah'] as $idx => $step)
                                            <li class="flex gap-2.5 sm:gap-3 items-start text-xs sm:text-sm text-[#14231C] leading-relaxed">
                                                <span class="w-5 h-5 sm:w-6 sm:h-6 shrink-0 rounded-full bg-[#EAF2EC] text-[#1B4332] text-[11px] sm:text-xs font-bold flex items-center justify-center mt-0.5">
                                                    {{ $idx + 1 }}
                                                </span>
                                                <span class="text-[#3C4A42] min-w-0 break-words">{{ $step }}</span>
                                            </li>
                                        @endforeach
                                    </ol>

                                    <div class="rounded-xl sm:rounded-2xl bg-[#FAF9F5] border border-[#E1DCC9] p-3.5 sm:p-4 text-xs text-[#5C6B62] leading-relaxed flex gap-2.5 items-start">
                                        <i class="bi bi-lightbulb-fill text-[#C9A227] text-base shrink-0 mt-0.5"></i>
                                        <div class="min-w-0 break-words">
                                            <strong class="text-[#1B4332]">Catatan Penyuluh (PPL):</strong> {{ $m['tips'] }}
                                        </div>
                                    </div>
                                </div>
                            </details>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="kosong" class="hidden bg-white border border-[#E1DCC9] rounded-2xl sm:rounded-3xl px-5 py-12 text-center mt-4">
                <span class="w-12 h-12 sm:w-14 sm:h-14 mx-auto rounded-2xl bg-[#EAF2EC] text-[#1B4332] flex items-center justify-center text-xl sm:text-2xl">
                    <i class="bi bi-search"></i>
                </span>
                <p class="font-semibold text-sm sm:text-base text-[#14231C] mt-4">Materi edukasi tidak ditemukan</p>
                <p class="text-xs sm:text-sm text-[#5C6B62] mt-1">Coba kata kunci lain atau pilih tab "Semua Materi".</p>
            </div>
        </section>

        {{-- ================= RINGKASAN 4 PILAR PERTANIAN MAJU ================= --}}
        <section class="w-full bg-[#EEF3E7] py-12 sm:py-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 reveal">
                <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
                    <p class="text-[#2D6A4F] font-semibold text-xs sm:text-sm mb-1.5">KUNCI KEBERHASILAN PANEN</p>
                    <h2 class="font-serif text-2xl sm:text-3xl text-[#1B4332] leading-snug">Empat pilar budi daya pertanian berkelanjutan</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    @foreach ([
                        ['bi-award', 'Benih Unggul Bermutu', 'Gunakan varietas tahan hama sesuai musim tanam dan bersertifikat resmi.'],
                        ['bi-layers', 'Tanah Sehat & Organik', 'Kembalikan bahan organik jerami/kompos untuk menjaga kesuburan jangka panjang.'],
                        ['bi-sliders', 'Sarana Produksi Tepat', 'Gunakan pupuk bersubsidi & BBM alsintan sesuai dosis dan kebutuhan riil lapangan.'],
                        ['bi-people', 'Kekompakan Poktan', 'Kelola jadwal tanam, irigasi, dan pengendalian hama secara serempak bersama kelompok.'],
                    ] as [$icon, $judul, $isi])
                        <div class="bg-white border border-[#E1DCC9] rounded-2xl p-5 sm:p-6">
                            <span class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-[#1B4332] text-white flex items-center justify-center text-lg sm:text-xl">
                                <i class="bi {{ $icon }}"></i>
                            </span>
                            <h3 class="font-semibold text-sm sm:text-base text-[#14231C] mt-4 sm:mt-5">{{ $judul }}</h3>
                            <p class="text-xs sm:text-sm text-[#5C6B62] mt-1.5 sm:mt-2 leading-relaxed">{{ $isi }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ================= PENUTUP ================= --}}
        <section class="relative w-full bg-[#1B4332] text-white overflow-hidden">
            <div class="absolute -top-24 -right-24 w-72 sm:w-80 h-72 sm:h-80 rounded-full bg-[#2D6A4F]/40 pointer-events-none"></div>
            <div class="absolute -bottom-32 -left-20 w-80 sm:w-96 h-80 sm:h-96 rounded-full bg-[#C9A227]/10 pointer-events-none"></div>

            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16 text-center reveal">
                <h2 class="font-serif text-2xl sm:text-3xl md:text-4xl leading-tight">Butuh konsultasi langsung dengan penyuluh?</h2>
                <p class="text-[#CFE3D6] text-xs sm:text-base mt-3 max-w-md mx-auto leading-relaxed">
                    Penyuluh Pertanian Lapangan (PPL) UPTD Warungkondang siap mendampingi kelompok tani di 11 desa binaan.
                </p>
                <div class="mt-6 sm:mt-7 flex flex-col sm:flex-row justify-center gap-3">
                    <a href="{{ route('infopublik.pelayanan') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#C9A227] hover:bg-[#D8B23A] text-[#1B4332] font-semibold text-sm px-7 py-3 rounded-full transition">
                        Lihat Pelayanan <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ route('hubungi') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border border-white/60 hover:bg-white/10 text-white font-semibold text-sm px-7 py-3 rounded-full transition">
                        Hubungi Penyuluh
                    </a>
                </div>
            </div>
        </section>
    </div>

    <script>
        (function () {
            const els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('in')); }
            else {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
                }, { threshold: 0.08 });
                els.forEach(e => io.observe(e));
            }

            const tabs = document.querySelectorAll('[data-filter]');
            const cari = document.getElementById('cari');
            const items = document.querySelectorAll('[data-item]');
            const kosong = document.getElementById('kosong');
            let kategoriAktif = 'semua';

            function terapkanFilter() {
                const q = cari ? cari.value.trim().toLowerCase() : '';
                let tampil = 0;

                items.forEach(it => {
                    const cocokKategori = kategoriAktif === 'semua' || it.dataset.kategori === kategoriAktif;
                    const cocokTeks = !q || it.dataset.teks.includes(q);
                    const muncul = cocokKategori && cocokTeks;

                    it.classList.toggle('hidden', !muncul);
                    if (muncul) tampil++;
                });

                if (kosong) kosong.classList.toggle('hidden', tampil > 0);
            }

            tabs.forEach(tab => tab.addEventListener('click', () => {
                kategoriAktif = tab.dataset.filter;
                tabs.forEach(t => t.setAttribute('aria-pressed', t === tab ? 'true' : 'false'));
                terapkanFilter();
            }));

            if (cari) {
                cari.addEventListener('input', terapkanFilter);
            }
        })();
    </script>

@endsection