<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Desa;
use App\Models\Poktan;
use App\Models\PoktanAnggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PoktanController extends Controller
{
    private const STATUS_TERIKAT = ['draft', 'diajukan', 'disetujui', 'ditolak'];

    private function minLuas(): float
    {
        return (float) config('uptd.min_luas_poktan_ha', 30);
    }

    private function maksAnggota(): int
    {
        return (int) config('uptd.maks_anggota_poktan', 35);
    }

    private function minAnggota(): int
    {
        return (int) config('uptd.min_anggota_poktan', 1);
    }

    // halaman utama

    public function index(Request $request): View
    {
        $user = $request->user();
        $poktan = $this->poktanSaya($user);
        $saya = null;
        $isKetua = false;

        if ($poktan) {
            $poktan->loadCount(['anggota as anggota_count' => fn ($q) => $q->where('status', '!=', 'nonaktif')]);
            $poktan->loadSum(['anggota as luas_total' => fn ($q) => $q->where('status', '!=', 'nonaktif')], 'luas_lahan_ha');
            $saya = $this->barisSaya($poktan);
            $isKetua = $this->adalahKetua($poktan);
        }

        return view('user.poktan.index', [
            'poktan' => $poktan,
            'saya' => $saya,
            'isKetua' => $isKetua,
            'minLuas' => $this->minLuas(),
            'maksAnggota' => $this->maksAnggota(),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($stop = $this->halangan($request)) {
            return $stop;
        }

        return view('user.poktan.create', ['desas' => Desa::orderBy('nama')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($stop = $this->halangan($request)) {
            return $stop;
        }

        $user = $request->user();

        $data = $request->validate([
            'nama_kelompok' => [
                'required', 'string', 'min:3', 'max:100',
                Rule::unique('poktans', 'nama_kelompok')->where(fn ($q) => $q->whereIn('status', ['draft', 'diajukan', 'disetujui'])),
            ],
            'desa_id' => ['required', 'exists:desas,id_desas'],
            'alamat' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'nama_kelompok.required' => 'Nama Kelompok Tani wajib diisi.',
            'nama_kelompok.min' => 'Nama Kelompok Tani minimal 3 karakter.',
            'nama_kelompok.unique' => 'Nama Kelompok Tani sudah terdaftar atau sedang diajukan.',
            'desa_id.required' => 'Pilih desa lokasi kelompok tani.',
            'alamat.required' => 'Alamat sekretariat wajib diisi.',
            'alamat.min' => 'Alamat sekretariat terlalu singkat.',
        ]);

        $poktan = DB::transaction(function () use ($data, $user) {
            $poktan = Poktan::create($data + [
                'status' => 'draft',
                'diajukan_oleh' => $user->id_users,
                'jumlah_anggota' => 0,
                'kode_undangan' => Poktan::buatKode(),
            ]);

            $poktan->anggota()->create([
                'user_id' => $user->id_users,
                'nama' => $user->name,
                'nik' => $user->nik,
                'no_hp' => $user->no_hp,
                'alamat' => $user->alamat,
                'jabatan' => 'ketua',
                'status' => 'menunggu',
            ]);

            return $poktan;
        });

        return redirect()->route('user.poktan.anggota', $poktan)
            ->with('status', 'Poktan dibuat. Bagikan kode undangan ke anggota, lalu lengkapi data Anda sendiri.');
    }

    public function show(Request $request, Poktan $poktan): View|RedirectResponse
    {
        $saya = $this->barisSaya($poktan);
        $isKetua = $this->adalahKetua($poktan);

        abort_unless($saya || $isKetua, 403);

        if ($poktan->status === 'draft') {
            return redirect()->route($isKetua ? 'user.poktan.anggota' : 'user.poktan.isi', $poktan);
        }

        $this->muat($poktan);

        return view('user.poktan.show', compact('poktan', 'isKetua', 'saya'));
    }

    /** Halaman Pratinjau & Unduh SK Pengukuhan Poktan Resmi */
    public function skResmi(Request $request, Poktan $poktan): View|RedirectResponse
    {
        $saya = $this->barisSaya($poktan);
        $isKetua = $this->adalahKetua($poktan);

        abort_unless($saya || $isKetua, 403);

        if ($poktan->status === 'draft') {
            return redirect()->route($isKetua ? 'user.poktan.anggota' : 'user.poktan.isi', $poktan);
        }

        $poktan->load('desa');

        return view('user.poktan.resmi', [
            'data' => $poktan,
            'isKetua' => $isKetua,
        ]);
    }

    // ------------------------------------------------------------------ ketua: kelola anggota

    /** Halaman Khusus Daftar Pengurus & Anggota Poktan (Status Disetujui) */
    public function daftarAnggota(Request $request, Poktan $poktan): View|RedirectResponse
    {
        $saya = $this->barisSaya($poktan);
        $isKetua = $this->adalahKetua($poktan);

        abort_unless($saya || $isKetua, 403);

        if ($poktan->status === 'draft') {
            return redirect()->route($isKetua ? 'user.poktan.anggota' : 'user.poktan.isi', $poktan);
        }

        $poktan->load([
            'desa',
            'anggota' => fn ($q) => $q->where('status', '!=', 'nonaktif')
                ->orderByRaw("FIELD(jabatan, 'ketua', 'sekretaris', 'bendahara', 'anggota')")
                ->orderBy('nama'),
        ]);

        return view('user.poktan.daftar-anggota', [
            'poktan' => $poktan,
            'saya' => $saya,
            'isKetua' => $isKetua,
        ]);
    }

    public function kelolaAnggotaPoktan(Request $request, Poktan $poktan): View|RedirectResponse
    {
        abort_unless($this->adalahKetua($poktan), 403);

        if ($poktan->status !== 'draft') {
            return redirect()->route('user.poktan.show', $poktan);
        }

        $this->muat($poktan);
        [$siap, $alasan] = $this->cekKesiapan($poktan);

        return view('user.poktan.anggota', [
            'poktan' => $poktan,
            'siap' => $siap,
            'alasan' => $alasan,
            'saya' => $this->barisSaya($poktan),
            'minLuas' => $this->minLuas(),
            'maksAnggota' => $this->maksAnggota(),
        ]);
    }

    public function kodeBaru(Poktan $poktan): RedirectResponse
    {
        abort_unless($this->adalahKetua($poktan) && $poktan->status === 'draft', 403);

        $poktan->update(['kode_undangan' => Poktan::buatKode()]);

        return back()->with('status', 'Kode undangan diganti. Kode lama tidak berlaku lagi.');
    }

    public function ubahJabatanAnggota(Request $request, Poktan $poktan, PoktanAnggota $anggota): RedirectResponse
    {
        abort_unless($this->adalahKetua($poktan) && $poktan->status === 'draft', 403);
        abort_unless((int) $anggota->poktan_id === (int) $poktan->id_poktans && $anggota->jabatan !== 'ketua', 403);

        $jabatan = $request->validate([
            'jabatan' => ['required', 'in:sekretaris,bendahara,anggota'],
        ])['jabatan'];

        if ($jabatan !== 'anggota'
            && $poktan->anggota()->where('jabatan', $jabatan)->where('id_poktan_anggotas', '!=', $anggota->id_poktan_anggotas)->exists()) {
            return back()->with('error', 'Jabatan '.$jabatan.' sudah dipegang anggota lain.');
        }

        $anggota->update(['jabatan' => $jabatan]);

        return back()->with('status', 'Jabatan '.$anggota->nama.' diubah menjadi '.$jabatan.'.');
    }

    public function anggotaDestroy(Poktan $poktan, PoktanAnggota $anggota): RedirectResponse
    {
        abort_unless($this->adalahKetua($poktan) && $poktan->status === 'draft', 403);
        abort_unless((int) $anggota->poktan_id === (int) $poktan->id_poktans && $anggota->jabatan !== 'ketua', 403);

        $nama = $anggota->nama;
        $this->hapusBerkas($anggota);
        $anggota->delete();

        return back()->with('status', $nama.' dikeluarkan dari poktan.');
    }

    public function ajukanPengukuhanPoktan(Poktan $poktan): RedirectResponse
    {
        abort_unless($this->adalahKetua($poktan) && $poktan->status === 'draft', 403);

        $this->muat($poktan);
        [$siap, $alasan] = $this->cekKesiapan($poktan);

        if (! $siap) {
            return back()->with('error', implode(' ', $alasan));
        }

        $aktif = $poktan->anggota->where('status', '!=', 'nonaktif');

        $poktan->update([
            'status' => 'diajukan',
            'nama_ketua' => $aktif->firstWhere('jabatan', 'ketua')->nama,
            'jumlah_anggota' => $aktif->count(),
            'luas_lahan_ha' => $aktif->sum('luas_lahan_ha'),
            'dikunci_at' => now(),
            'catatan_admin' => null,
        ]);

        return redirect()->route('user.poktan')
            ->with('status', 'Pengajuan poktan terkirim. Menunggu verifikasi admin UPTD.');
    }

    public function bukaPerbaikanPoktan(Poktan $poktan): RedirectResponse
    {
        abort_unless($this->adalahKetua($poktan) && $poktan->status === 'ditolak', 403);

        $poktan->update(['status' => 'draft', 'dikunci_at' => null]);

        return redirect()->route('user.poktan.anggota', $poktan)
            ->with('status', 'Pengajuan dibuka kembali. Perbaiki sesuai catatan admin lalu ajukan lagi.');
    }

    // ------------------------------------------------------------------ anggota: gabung & isi data sendiri

    public function gabung(Request $request): View|RedirectResponse
    {
        if ($this->sudahTerikat($request->user())) {
            session()->forget('kode_undangan');

            return redirect()->route('user.poktan')->with('error', 'Anda sudah terdaftar di sebuah poktan.');
        }

        $kode = strtoupper(trim((string) $request->query('kode')));

        if ($kode !== '') {
            [$poktan, $galat] = $this->periksaKode($request->user(), $kode);

            if (! $galat) {
                $poktan->load('desa');

                return view('user.poktan.gabung', [
                    'poktan' => $poktan,
                    'kode' => $kode,
                    'ketuaNama' => $poktan->anggota()->where('jabatan', 'ketua')->value('nama'),
                    'jumlah' => $poktan->anggota()->where('status', '!=', 'nonaktif')->count(),
                    'maksAnggota' => $this->maksAnggota(),
                ]);
            }

            session()->forget('kode_undangan');

            return view('user.poktan.gabung', ['poktan' => null, 'kode' => $kode])
                ->withErrors(['kode' => $galat]);
        }

        return view('user.poktan.gabung', ['poktan' => null, 'kode' => '']);
    }

    public function gabungCek(Request $request): RedirectResponse
    {
        $request->validate(['kode' => ['required', 'string', 'max:20']]);

        return redirect()->route('user.poktan.gabung', [
            'kode' => strtoupper(trim($request->kode)),
        ]);
    }

    public function gabungKonfirmasi(Request $request): RedirectResponse
    {
        $request->validate(['kode' => ['required', 'string', 'max:20']]);
        $user = $request->user();
        $kode = strtoupper(trim($request->kode));

        [$poktan, $galat] = DB::transaction(function () use ($user, $kode) {
            Poktan::where('kode_undangan', $kode)->lockForUpdate()->first();

            [$p, $galat] = $this->periksaKode($user, $kode);
            if ($galat) {
                return [null, $galat];
            }

            $p->anggota()->create([
                'user_id' => $user->id_users,
                'nama' => $user->name,
                'nik' => $user->nik,
                'no_hp' => $user->no_hp,
                'alamat' => $user->alamat,
                'jabatan' => 'anggota',
                'status' => 'menunggu',
            ]);

            return [$p, null];
        });

        session()->forget('kode_undangan');

        if ($galat) {
            return redirect()->route('user.poktan.gabung')->with('error', $galat);
        }

        return redirect()->route('user.poktan.isi', $poktan)
            ->with('status', 'Anda bergabung ke '.$poktan->nama_kelompok.'. Lengkapi data diri dan unggah berkas Anda.');
    }

    public function gabungBatal(): RedirectResponse
    {
        session()->forget('kode_undangan');

        return back();
    }

    public function isiBiodataAnggota(Poktan $poktan): View|RedirectResponse
    {
        $saya = $this->barisSaya($poktan);
        abort_unless($saya, 403);

        if ($poktan->status !== 'draft') {
            return redirect()->route('user.poktan.show', $poktan);
        }

        $poktan->load('desa');

        return view('user.poktan.isi', [
            'poktan' => $poktan,
            'saya' => $saya,
            'isKetua' => $this->adalahKetua($poktan),
        ]);
    }

    public function simpanBiodataAnggota(Request $request, Poktan $poktan): RedirectResponse
    {
        $saya = $this->barisSaya($poktan);
        abort_unless($saya && $poktan->status === 'draft', 403);

        // 1. Validasi & simpan berkas terlebih dahulu agar tidak hilang jika input teks gagal validasi
        $request->validate([
            'file_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'file_kk' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'file_sppt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $berkasTersimpan = false;
        foreach (['file_ktp', 'file_kk', 'file_sppt'] as $f) {
            if ($request->hasFile($f)) {
                if ($saya->{$f}) {
                    Storage::disk('local')->delete($saya->{$f});
                }
                $saya->{$f} = $request->file($f)->store('poktan/anggota', 'local');
                $berkasTersimpan = true;
            }
        }
        if ($berkasTersimpan) {
            $saya->save();
        }

        // 2. Validasi seluruh biodata & kelengkapan berkas
        $berkasWajib = fn (string $f) => [$saya->{$f} ? 'nullable' : 'required'];

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nomor_kk' => ['required', 'digits:16'],
            'nama_ibu_kandung' => ['required', 'string', 'max:100'],
            'tempat_lahir' => ['required', 'string', 'max:60'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'no_hp' => ['required', 'string', 'max:15'],
            'alamat' => ['required', 'string', 'max:500'],
            'luas_lahan_ha' => ['required', 'numeric', 'min:0.01', 'max:9999'],
            'file_ktp' => $berkasWajib('file_ktp'),
            'file_kk' => $berkasWajib('file_kk'),
            'file_sppt' => $berkasWajib('file_sppt'),
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nomor_kk.required' => 'Nomor KK wajib diisi.',
            'nomor_kk.digits' => 'Nomor KK harus tepat 16 digit angka.',
            'nama_ibu_kandung.required' => 'Nama ibu kandung wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'no_hp.required' => 'Nomor HP/WA wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'luas_lahan_ha.required' => 'Luas lahan sawah sesuai SPPT wajib diisi.',
            'luas_lahan_ha.min' => 'Luas lahan minimal 0,01 ha.',
            'file_ktp.required' => 'Berkas KTP wajib diunggah.',
            'file_kk.required' => 'Berkas Kartu Keluarga (KK) wajib diunggah.',
            'file_sppt.required' => 'Berkas SPPT Sawah wajib diunggah.',
        ]);

        $data['nik'] = $request->user()->nik;

        if ($data['nik']) {
            $ganda = PoktanAnggota::where('nik', $data['nik'])
                ->where('id_poktan_anggotas', '!=', $saya->id_poktan_anggotas)
                ->where('status', '!=', 'nonaktif')
                ->whereHas('poktan', fn ($q) => $q->whereIn('status', self::STATUS_TERIKAT))
                ->exists();

            if ($ganda) {
                return back()->withErrors(['nama' => 'NIK akun Anda sudah tercatat di poktan lain. Hubungi petugas UPTD.'])->withInput();
            }
        }

        unset($data['file_ktp'], $data['file_kk'], $data['file_sppt']);

        $saya->fill($data);
        $saya->status = ($saya->file_ktp && $saya->file_kk && $saya->file_sppt) ? 'lengkap' : 'menunggu';
        $saya->save();

        $tujuan = $this->adalahKetua($poktan) ? 'user.poktan.anggota' : 'user.poktan';

        return redirect()->route($tujuan, $tujuan === 'user.poktan.anggota' ? $poktan : [])
            ->with('status', 'Data Anda tersimpan'.($saya->status === 'lengkap' ? ' dan sudah lengkap.' : ', tetapi berkas belum lengkap.'));
    }

    public function keluar(Poktan $poktan): RedirectResponse
    {
        $saya = $this->barisSaya($poktan);
        abort_unless($saya && $saya->jabatan !== 'ketua' && $poktan->status === 'draft', 403);

        $this->hapusBerkas($saya);
        $saya->delete();

        return redirect()->route('user.poktan')->with('status', 'Anda keluar dari poktan.');
    }

    public function lihatBerkasAnggota(Request $request, Poktan $poktan, PoktanAnggota $anggota, string $jenis)
    {
        abort_unless(
            in_array($jenis, ['ktp', 'kk', 'sppt'], true)
            && (int) $anggota->poktan_id === (int) $poktan->id_poktans
            && (int) $anggota->user_id === (int) $request->user()->id_users,
            404
        );

        $path = $anggota->{'file_'.$jenis};
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    // ------------------------------------------------------------------ pembantu

    private function adalahKetua(Poktan $poktan): bool
    {
        return (int) $poktan->diajukan_oleh === (int) auth()->id();
    }

    private function barisSaya(Poktan $poktan): ?PoktanAnggota
    {
        return $poktan->anggota()->where('user_id', auth()->id())->first();
    }

    private function poktanSaya($user): ?Poktan
    {
        $baris = PoktanAnggota::where('user_id', $user->id_users)
            ->where('status', '!=', 'nonaktif')
            ->whereHas('poktan', fn ($q) => $q->whereIn('status', self::STATUS_TERIKAT))
            ->latest('id_poktan_anggotas')
            ->first();

        if ($baris) {
            return Poktan::with('desa')->find($baris->poktan_id);
        }

        return Poktan::with('desa')
            ->where('diajukan_oleh', $user->id_users)
            ->whereIn('status', self::STATUS_TERIKAT)
            ->latest('id_poktans')
            ->first();
    }

    private function sudahTerikat($user): bool
    {
        $diAnggota = PoktanAnggota::where(function ($q) use ($user) {
            $q->where('user_id', $user->id_users);
            if ($user->nik) {
                $q->orWhere('nik', $user->nik);
            }
        })
            ->where('status', '!=', 'nonaktif')
            ->whereHas('poktan', fn ($q) => $q->whereIn('status', self::STATUS_TERIKAT))
            ->exists();

        if ($diAnggota) {
            return true;
        }

        return Poktan::where('diajukan_oleh', $user->id_users)
            ->whereIn('status', self::STATUS_TERIKAT)
            ->exists();
    }

    private function halangan(Request $request): ?RedirectResponse
    {
        if ($this->sudahTerikat($request->user())) {
            return redirect()->route('user.poktan')->with('error', 'Anda sudah memiliki atau tergabung dalam sebuah poktan.');
        }

        return null;
    }

    private function periksaKode($user, string $kode): array
    {
        if ($this->sudahTerikat($user)) {
            return [null, 'Anda sudah terdaftar di sebuah poktan.'];
        }

        $poktan = Poktan::where('kode_undangan', $kode)->first();

        if (! $poktan) {
            return [null, 'Kode tidak ditemukan. Periksa kembali dengan ketua poktan.'];
        }
        if ($poktan->status !== 'draft' || $poktan->dikunci_at) {
            return [null, 'Poktan ini sudah tidak menerima anggota baru.'];
        }
        if ($poktan->anggota()->where('status', '!=', 'nonaktif')->count() >= $this->maksAnggota()) {
            return [null, 'Jumlah anggota poktan ini sudah penuh.'];
        }

        return [$poktan, null];
    }

    private function muat(Poktan $poktan): void
    {
        $poktan->load([
            'desa',
            'anggota' => fn ($q) => $q
                ->orderByRaw("FIELD(jabatan, 'ketua', 'sekretaris', 'bendahara', 'anggota')")
                ->orderBy('nama'),
        ]);
    }

    private function hapusBerkas(PoktanAnggota $a): void
    {
        Storage::disk('local')->delete(array_filter([$a->file_ktp, $a->file_kk, $a->file_sppt]));
    }

    private function cekKesiapan(Poktan $poktan): array
    {
        $alasan = [];
        $fmt = fn ($n) => number_format($n, 2, ',', '.');
        $aktif = $poktan->anggota->where('status', '!=', 'nonaktif');

        if ($aktif->count() < $this->minAnggota()) {
            $alasan[] = 'Minimal '.$this->minAnggota().' anggota.';
        }
        if ($aktif->count() > $this->maksAnggota()) {
            $alasan[] = 'Anggota melebihi batas '.$this->maksAnggota().' orang.';
        }
        if ($aktif->where('jabatan', 'ketua')->count() !== 1) {
            $alasan[] = 'Harus ada tepat 1 ketua.';
        }

        $belum = $aktif->whereNotIn('status', ['lengkap', 'aktif']);
        if ($belum->isNotEmpty()) {
            $alasan[] = 'Menunggu data lengkap dari: '.$belum->pluck('nama')->filter()->implode(', ').'.';
        }

        $total = (float) $aktif->sum('luas_lahan_ha');
        $min = $this->minLuas();
        if ($total < $min) {
            $alasan[] = 'Total luas lahan '.$fmt($total).' ha, kurang '.$fmt($min - $total).' ha dari minimal '.$fmt($min).' ha.';
        }

        $desa = $poktan->desa;
        if (! $desa) {
            $alasan[] = 'Desa belum dipilih.';
        } elseif ($desa->batasHa() !== null && $total > $desa->sisaHa()) {
            $alasan[] = 'Total luas lahan melebihi sisa batas luas sawah desa '.$desa->nama.' ('.$fmt($desa->sisaHa()).' ha).';
        }

        return [empty($alasan), $alasan];
    }
}
