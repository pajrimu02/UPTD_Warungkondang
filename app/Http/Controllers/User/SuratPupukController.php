<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Poktan;
use App\Models\SuratPupuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuratPupukController extends Controller
{
    private function tolak(): RedirectResponse
    {
        return redirect()->route('user.surat-pengajuan.index')->with(
            'error',
            'Surat pupuk hanya bisa diajukan oleh pengaju poktan atau ketua poktan yang sudah disetujui. Pastikan NIK di profil sama dengan NIK ketua.'
        );
    }

    private function penyuluhUntukPoktan(Poktan $poktan): ?array
    {
        $poktan->loadMissing('desa');
        $namaDesa = trim((string) ($poktan->desa?->nama_desa ?? $poktan->desa?->nama ?? ''));

        if ($namaDesa === '') {
            return null;
        }

        return collect(config('uptd.penyuluh', []))->first(function ($ppl) use ($namaDesa) {
            $wilayah = array_map(fn ($d) => mb_strtolower(trim($d)), $ppl['wilayah_desa'] ?? []);

            return in_array(mb_strtolower($namaDesa), $wilayah, true);
        });
    }

    public function index(Request $request): View
    {
        $suratPupuks = SuratPupuk::withCount('items')
            ->where('user_id', $request->user()->id_users)
            ->latest()
            ->paginate(10);

        return view('user.surat-pupuk.index', compact('suratPupuks'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $poktan = $request->user()->poktanPengelola();
        if (! $poktan) {
            return $this->tolak();
        }

        $poktan->load([
            'desa',
            'anggota' => fn ($q) => $q->where('status', '!=', 'nonaktif')->orderBy('nama'),
        ]);

        if ($poktan->anggota->isEmpty()) {
            return redirect()->route('user.surat-pengajuan.index')->with('error', 'Poktan belum punya anggota aktif.');
        }

        $penyuluhOtomatis = $this->penyuluhUntukPoktan($poktan);
        $penyuluhList = config('uptd.penyuluh', []);
        $kiosList = config('kios_pupuk', []);

        return view('user.surat-pupuk.create', compact('poktan', 'penyuluhOtomatis', 'penyuluhList', 'kiosList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $poktan = $request->user()->poktanPengelola();
        if (! $poktan) {
            return $this->tolak();
        }

        $anggotaMap = $poktan->anggota()
            ->where('status', '!=', 'nonaktif')
            ->get()
            ->keyBy(fn ($a) => (string) $a->id_poktan_anggotas);

        $items = collect($request->input('items', []))
            ->filter(fn ($row, $id) => ! empty($row['include']) && $anggotaMap->has((string) $id))
            ->all();
        $request->merge(['items' => $items]);

        $penyuluhOtomatis = $this->penyuluhUntukPoktan($poktan);
        if ($penyuluhOtomatis) {
            $request->merge(['nama_penyuluh' => $penyuluhOtomatis['nama']]);
        }

        $validPenyuluh = collect(config('uptd.penyuluh', []))->pluck('nama')->all();
        $kiosList = collect(config('kios_pupuk', []));

        $validator = Validator::make($request->all(), [
            'nama_penyuluh' => ['required', 'string', 'max:100', Rule::in($validPenyuluh)],
            'kode_desa' => ['nullable', 'string', 'max:20'],
            'kode_kios' => ['nullable', 'string', 'max:30'],
            'nama_kios' => ['required', 'string', 'max:100', Rule::in($kiosList->pluck('nama')->all())],
            'gapoktan' => ['nullable', 'string', 'max:100'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.nama_petani' => ['required', 'string', 'max:100'],
            'items.*.nik' => ['required', 'digits:16'],
            'items.*.tempat_lahir' => ['required', 'string', 'max:60'],
            'items.*.tanggal_lahir' => ['required', 'date', 'before:today'],
            'items.*.nama_ibu_kandung' => ['required', 'string', 'max:100'],
            'items.*.alamat' => ['required', 'string', 'max:500'],
            'items.*.subsektor' => ['required', 'in:Tanaman Pangan,Hortikultura,Perkebunan,Peternakan,Petambak'],
            'items.*.musim' => ['required', 'array', 'size:3'],
            'items.*.musim.*.komoditas' => ['nullable', 'string', 'max:100'],
            'items.*.musim.*.luas' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'items.*.musim.*.urea' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'items.*.musim.*.npk' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'items.*.musim.*.npk_formula' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'items.*.musim.*.organik' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'items.*.musim.*.za' => ['nullable', 'numeric', 'min:0', 'max:100000'],
        ], [
            'nama_penyuluh.required' => 'Nama Penyuluh (PPL) wajib dipilih.',
            'nama_kios.required' => 'Nama Kios Pengecer wajib dipilih.',
            'items.required' => 'Centang minimal satu anggota petani untuk diajukan.',
            'items.*.nama_petani.required' => 'Nama petani wajib diisi.',
            'items.*.nik.required' => 'NIK petani wajib diisi.',
            'items.*.nik.digits' => 'NIK harus tepat 16 digit angka.',
            'items.*.tempat_lahir.required' => 'Tempat lahir petani wajib diisi.',
            'items.*.tanggal_lahir.required' => 'Tanggal lahir petani wajib diisi.',
            'items.*.tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'items.*.nama_ibu_kandung.required' => 'Nama ibu kandung wajib diisi.',
            'items.*.alamat.required' => 'Alamat petani wajib diisi.',
        ]);

        // Validasi logika e-RDKK per petani yang dicentang
        $validator->after(function ($v) use ($items, $anggotaMap) {
            foreach ($items as $anggotaId => $row) {
                $anggota = $anggotaMap->get((string) $anggotaId);
                $nama = $row['nama_petani'] ?? $anggota?->nama ?? 'Petani';
                $batasLahan = (float) ($anggota?->luas_lahan_ha ?? 0);
                $adaMusimTerisi = false;

                foreach ([0, 1, 2] as $m) {
                    $musim = $row['musim'][$m] ?? [];
                    $komoditas = trim((string) ($musim['komoditas'] ?? ''));
                    $luas = (float) ($musim['luas'] ?? 0);
                    $totalPupuk = (float) ($musim['urea'] ?? 0)
                        + (float) ($musim['npk'] ?? 0)
                        + (float) ($musim['npk_formula'] ?? 0)
                        + (float) ($musim['organik'] ?? 0)
                        + (float) ($musim['za'] ?? 0);

                    $adaIsianDiMusimIni = $komoditas !== '' || $totalPupuk > 0;

                    if (! $adaIsianDiMusimIni) {
                        continue;
                    }

                    $labelMusim = 'Musim Tanam '.($m + 1);

                    if ($komoditas === '') {
                        $v->errors()->add("items.$anggotaId.musim.$m.komoditas", "{$nama} ({$labelMusim}): Komoditas wajib diisi jika mengajukan pupuk.");
                    }

                    if ($luas <= 0) {
                        $v->errors()->add("items.$anggotaId.musim.$m.luas", "{$nama} ({$labelMusim}): Luas tanam (Ha) wajib lebih dari 0.");
                    } elseif ($batasLahan > 0 && $luas > $batasLahan) {
                        $v->errors()->add("items.$anggotaId.musim.$m.luas", "{$nama} ({$labelMusim}): Luas tanam ({$luas} ha) melebihi luas lahan SPPT anggota ({$batasLahan} ha).");
                    }

                    if ($totalPupuk <= 0) {
                        $v->errors()->add("items.$anggotaId.musim.$m.urea", "{$nama} ({$labelMusim}): Isi minimal satu jenis kebutuhan pupuk (kg) > 0.");
                    }

                    if ($komoditas !== '' && $luas > 0 && $totalPupuk > 0) {
                        $adaMusimTerisi = true;
                    }
                }

                if (! $adaMusimTerisi) {
                    $v->errors()->add("items.$anggotaId.include", "{$nama}: Wajib mengisi minimal 1 Musim Tanam lengkap (Komoditas, Luas Tanam > 0, dan jumlah pupuk > 0).");
                }
            }
        });

        $data = $validator->validate();

        $kiosDipilih = $kiosList->firstWhere('nama', $data['nama_kios'] ?? null);
        $data['kode_kios'] = $kiosDipilih['kode'] ?? null;

        $surat = DB::transaction(function () use ($data, $poktan, $request) {
            $surat = SuratPupuk::create([
                'user_id' => $request->user()->id_users,
                'poktan_id' => $poktan->id_poktans,
                'nama_penyuluh' => $data['nama_penyuluh'],
                'kode_desa' => $data['kode_desa'] ?? null,
                'kode_kios' => $data['kode_kios'] ?? null,
                'nama_kios' => $data['nama_kios'] ?? null,
                'gapoktan' => $data['gapoktan'] ?? null,
                'status' => 'diajukan',
            ]);

            foreach ($data['items'] as $anggotaId => $row) {
                $musim = collect($row['musim'])->values()->map(fn ($m) => [
                    'komoditas' => ($m['komoditas'] ?? '') !== '' ? $m['komoditas'] : '-',
                    'luas' => (float) ($m['luas'] ?? 0),
                    'urea' => (float) ($m['urea'] ?? 0),
                    'npk' => (float) ($m['npk'] ?? 0),
                    'npk_formula' => (float) ($m['npk_formula'] ?? 0),
                    'organik' => (float) ($m['organik'] ?? 0),
                    'za' => (float) ($m['za'] ?? 0),
                ])->all();

                $surat->items()->create(array_merge($row, [
                    'poktan_anggota_id' => $anggotaId,
                    'musim' => $musim,
                ]));

                $poktan->anggota()->whereKey($anggotaId)->update([
                    'tempat_lahir' => $row['tempat_lahir'],
                    'tanggal_lahir' => $row['tanggal_lahir'],
                    'nama_ibu_kandung' => $row['nama_ibu_kandung'],
                ]);
            }

            return $surat;
        });

        return redirect()->route('user.surat-pupuk.index', $surat)->with('status', 'Pengajuan pupuk berhasil dikirim.');
    }

    public function show(SuratPupuk $surat_pupuk): View
    {
        abort_unless((int) $surat_pupuk->user_id === (int) auth()->id(), 403);
        $surat_pupuk->load('poktan', 'items');

        return view('user.surat-pupuk.show', ['data' => $surat_pupuk]);
    }

    public function lihatSuratResmi(SuratPupuk $surat_pupuk): View
    {
        abort_unless((int) $surat_pupuk->user_id === (int) auth()->id(), 403);
        $surat_pupuk->load('disetujuiOleh');

        return view('user.surat-pupuk.resmi', ['data' => $surat_pupuk]);
    }
}
