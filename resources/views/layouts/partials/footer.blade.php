<footer class="bg-[#14231C] text-[#CFE3D6] border-t border-white/10">
    <div class="max-w-6xl mx-auto px-6 py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">

        {{-- Brand + Sosmed --}}
        <div>
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-[#1B4332] border border-white/15 text-[#E9C85A] flex items-center justify-center text-lg shrink-0">
                    <i class="bi bi-flower1"></i>
                </span>
                <div>
                    <p class="text-white font-semibold text-base leading-tight">UPTD Pertanian</p>
                    <p class="text-xs text-[#9FB3A6] mt-0.5">BPP Kec. Warungkondang</p>
                </div>
            </div>

            <p class="mt-4 text-sm leading-relaxed text-[#CFE3D6]/90 max-w-xs">
                Melayani petani dan kelompok tani Kecamatan Warungkondang, Kabupaten Cianjur dalam pengajuan rekomendasi BBM solar, pupuk bersubsidi, serta pendampingan penyuluhan lapangan.
            </p>

            <div class="flex items-center gap-2.5 mt-5">
                <a href="https://www.instagram.com/uptdppwarungkondang?knvt=MWxpeWlqNDYwa3ZlbQ=="
                   target="_blank" rel="noopener" aria-label="Instagram @uptdppwarungkondang"
                   class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C9A227] hover:text-[#14231C] flex items-center justify-center transition">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="https://www.facebook.com/share/1CSNzZWd5F/"
                   target="_blank" rel="noopener" aria-label="Facebook UPTD Pertanian Warungkondang"
                   class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C9A227] hover:text-[#14231C] flex items-center justify-center transition">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="https://wa.me/6285659471337"
                   target="_blank" rel="noopener" aria-label="WhatsApp Layanan UPTD"
                   class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C9A227] hover:text-[#14231C] flex items-center justify-center transition">
                    <i class="bi bi-whatsapp"></i>
                </a>
                <a href="https://maps.app.goo.gl/vAa9DdxBsB2DmCP76"
                   target="_blank" rel="noopener" aria-label="Lokasi Google Maps BPP Warungkondang"
                   class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C9A227] hover:text-[#14231C] flex items-center justify-center transition">
                    <i class="bi bi-geo-alt"></i>
                </a>
            </div>
        </div>

        {{-- Navigasi Utama --}}
        <div>
            <p class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Navigasi</p>
            <ul class="space-y-2.5 text-sm">
                <li>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Beranda
                    </a>
                </li>
                <li>
                    <a href="{{ route('tentang') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Tentang Kami
                    </a>
                </li>
                <li>
                    <a href="{{ route('faq') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Pertanyaan Umum (FAQ)
                    </a>
                </li>
                <li>
                    <a href="{{ route('kritiksaran.publik') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Kritik & Saran
                    </a>
                </li>
                <li>
                    <a href="{{ route('hubungi') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Hubungi Kami
                    </a>
                </li>
            </ul>
        </div>

        {{-- Informasi Publik & Galeri --}}
        <div>
            <p class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Informasi Publik</p>
            <ul class="space-y-2.5 text-sm">
                <li>
                    <a href="{{ route('infopublik.pelayanan') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Standar Pelayanan
                    </a>
                </li>
                <li>
                    <a href="{{ route('infopublik.stokkuota') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Stok & Kuota Subsidi
                    </a>
                </li>
                <li>
                    <a href="{{ route('infopublik.informasi') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Pengumuman & Berita
                    </a>
                </li>
                <li>
                    <a href="{{ route('infopublik.edukasi') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Panduan Edukasi Tani
                    </a>
                </li>
                <li>
                    <a href="{{ route('galeri.foto') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Galeri Foto
                    </a>
                </li>
                <li>
                    <a href="{{ route('galeri.video') }}" class="inline-flex items-center gap-2 hover:text-[#E9C85A] transition">
                        <i class="bi bi-chevron-right text-[10px] text-[#C9A227]"></i> Galeri Video
                    </a>
                </li>
            </ul>
        </div>

        {{-- Kontak & Jam Layanan --}}
        <div>
            <p class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Kontak & Lokasi</p>
            <ul class="space-y-3.5 text-sm">
                <li class="flex items-start gap-3">
                    <i class="bi bi-geo-alt-fill mt-1 text-[#C9A227] shrink-0"></i>
                    <a href="https://maps.app.goo.gl/vAa9DdxBsB2DmCP76" target="_blank" rel="noopener" class="hover:text-white leading-relaxed transition">
                        Balai Penyuluhan Pertanian Warungkondang<br>
                        <span class="text-xs text-[#9FB3A6]">44V6+72M, Ciwalen, Kec. Warungkondang, Kab. Cianjur 43261</span>
                    </a>
                </li>
                <li class="flex items-start gap-3">
                    <i class="bi bi-whatsapp mt-1 text-[#C9A227] shrink-0"></i>
                    <div class="space-y-1">
                        <a href="https://wa.me/6285659471337" target="_blank" rel="noopener" class="block hover:text-white transition">
                            0856-5947-1337 <span class="text-xs text-[#9FB3A6]">(Kasubag TU)</span>
                        </a>
                        <a href="https://wa.me/6281911893767" target="_blank" rel="noopener" class="block hover:text-white transition">
                            0819-1189-3767 <span class="text-xs text-[#9FB3A6]">(Kepala UPTD)</span>
                        </a>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <i class="bi bi-clock-fill mt-1 text-[#C9A227] shrink-0"></i>
                    <div>
                        <p class="text-white/95">Senin – Jumat</p>
                        <p class="text-xs text-[#9FB3A6]">08.00 – 16.00 WIB (Sabtu–Minggu Tutup)</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10 bg-[#0F1B15]">
        <div class="max-w-6xl mx-auto px-6 py-5 flex flex-col md:flex-row items-center justify-between gap-2 text-xs text-[#9FB3A6]">
            <p>&copy; {{ date('Y') }} UPTD Pelayanan Pertanian / BPP Kecamatan Warungkondang — DTPHPKP Kabupaten Cianjur.</p>
            <p>Sistem Informasi Pelayanan Pertanian &amp; Rekomendasi Subsidi.</p>
        </div>
    </div>
</footer>