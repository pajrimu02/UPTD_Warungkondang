<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuratSolar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SuratSolarController extends Controller
{
    public function index(Request $request): View
    {
        $suratSolars = SuratSolar::with('user')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.surat-solar.index', compact('suratSolars'));
    }

    public function show(SuratSolar $suratSolar): View
    {
        $suratSolar->load('user', 'poktan', 'disetujuiOleh');

        return view('admin.surat-solar.show', compact('suratSolar'));
    }

    public function update(Request $request, SuratSolar $suratSolar): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:diajukan,diproses,ditolak,diterima'],
            'alokasi_volume' => ['nullable', 'numeric', 'min:1', 'max:10000'],
            'tempat_pengambilan' => ['nullable', 'string', 'max:120'],
            'nomor_penyalur' => ['nullable', 'string', 'max:50'],
            'alamat_penyalur' => ['nullable', 'string', 'max:500'],
            'alat_pembelian' => ['nullable', 'string', 'max:100'],
            'berlaku_sampai' => ['nullable', 'date', 'after_or_equal:today'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'alokasi_volume.min' => 'Alokasi volume BBM minimal 1 liter.',
            'berlaku_sampai.after_or_equal' => 'Tanggal berlaku surat tidak boleh sebelum hari ini.',
        ]);

        if ($validated['status'] === 'diterima' && ! $suratSolar->diserahkan_at) {
            return back()->withErrors(['status' => 'Status "Diterima" terisi otomatis saat surat dikirim ke petani.'])->withInput();
        }

        if ($validated['status'] === 'ditolak' && blank($validated['catatan_admin'] ?? null)) {
            return back()->withErrors(['catatan_admin' => 'Isi alasan penolakan pada kolom Catatan Admin.'])->withInput();
        }

        if ($validated['status'] === 'diproses') {
            $kurang = collect([
                'alokasi_volume' => 'Alokasi Volume (Liter per Minggu)',
                'berlaku_sampai' => 'Berlaku Sampai',
                'tempat_pengambilan' => 'Tempat Pengambilan',
                'nomor_penyalur' => 'Nomor Penyalur',
                'alamat_penyalur' => 'Alamat Penyalur',
                'alat_pembelian' => 'Alat Pembelian',
            ])->filter(fn ($label, $field) => blank($validated[$field] ?? null));

            if ($kurang->isNotEmpty()) {
                return back()->withErrors([
                    'status' => 'Lengkapi kolom hasil verifikasi: '.$kurang->implode(', ').'.',
                ])->withInput();
            }
        }

        $namaPemohon = $suratSolar->nama_pemohon ?? $suratSolar->user->name;
        $pesan = 'Keputusan pengajuan solar "'.$namaPemohon.'" berhasil disimpan.';

        if ($validated['status'] === 'diproses') {
            if (! $suratSolar->nomor_surat) {
                $validated['disetujui_oleh'] = Auth::id();
                $validated['disetujui_at'] = now();
                $validated['nomor_surat'] = SuratSolar::generateNomorSurat();
            }
            if (! $suratSolar->ttd_dikirim_at) {
                $validated['ttd_dikirim_at'] = now();
                $pesan = 'Pengajuan solar "'.$namaPemohon.'" disetujui, nomor surat terbit, dan langsung diteruskan ke Kasubbag TU untuk ditandatangani.';
            }
        } elseif ($validated['status'] === 'ditolak') {
            $pesan = 'Pengajuan solar "'.$namaPemohon.'" ditolak dan catatan penolakan telah disimpan.';
        }

        if (filled($validated['catatan_admin'] ?? null) && $validated['status'] !== 'ditolak') {
            $pesan .= ' Catatan admin juga tersimpan.';
        }

        $suratSolar->update($validated);

        return redirect()->route('admin.surat-solar.kelola', $suratSolar)->with('success', $pesan);
    }

    public function cetakLembarKerja(SuratSolar $suratSolar)
    {
        $suratSolar->load('user', 'poktan');

        return Pdf::loadView('pdf.surat-rekomendasi-solar', compact('suratSolar'))
            ->setPaper('a4')
            ->stream('Surat-Rekomendasi-'.$suratSolar->id_surat_solars.'.pdf');
    }

    public function lihatBerkasAnggota(SuratSolar $suratSolar, string $jenis)
{
    $petaKolom = [
        'ktp' => ['file_ktp', 'KTP'],
        'sku' => ['file_sku', 'SKU'],
        'mesin' => ['file_foto_mesin', 'Foto_Mesin'],
        'surat' => ['file_surat_resmi', 'Surat_Rekomendasi_Solar'],
    ];

    abort_unless(isset($petaKolom[$jenis]), 404);

    [$kolom, $label] = $petaKolom[$jenis];
    $path = $suratSolar->{$kolom};

    abort_unless($path && Storage::disk('public')->exists($path), 404);

    $fullPath = Storage::disk('public')->path($path);
    $ext = pathinfo($fullPath, PATHINFO_EXTENSION);

    $namaPemohon = \Illuminate\Support\Str::slug($suratSolar->nama_pemohon ?? $suratSolar->user->name ?? 'pemohon', '_');
    $namaFile = $label.'_'.$namaPemohon.'.'.$ext;

    return response()->file($fullPath, [
        'Content-Disposition' => 'inline; filename="'.$namaFile.'"',
    ]);
}


    public function uploadSurat(Request $request, SuratSolar $suratSolar): RedirectResponse
    {
        $request->validate([
            'file_surat_resmi' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ]);

        if ($suratSolar->file_surat_resmi) {
            Storage::disk('public')->delete($suratSolar->file_surat_resmi);
        }

        $suratSolar->update([
            'file_surat_resmi' => $request->file('file_surat_resmi')->store('surat-resmi', 'public'),
            'ttd_kembali_at' => $suratSolar->ttd_kembali_at ?? now(),
        ]);

        return redirect()->route('admin.surat-solar.kelola', $suratSolar)
            ->with('success', 'Scan surat berhasil diarsipkan.');
    }

    public function verifikasiSuratSolar(SuratSolar $suratSolar): View
    {
        $suratSolar->load('user', 'poktan', 'disetujuiOleh');

        return view('admin.surat-solar.kelola', [
            'suratSolar' => $suratSolar,
            'isian' => $suratSolar->isianOtomatis(),
        ]);
    }

    public function teruskanKePejabatTtd(Request $request, SuratSolar $suratSolar): RedirectResponse
    {
        $aksi = $request->validate([
            'aksi' => ['required', 'in:kirim_ketua,serahkan'],
        ])['aksi'];

        $s = $suratSolar;

        if ($aksi === 'kirim_ketua') {
            if (! in_array($s->status, ['diproses', 'diterima'], true) || ! $s->nomor_surat || blank($s->alokasi_volume)) {
                return back()->with('error', 'Surat belum lengkap. Pilih status Diproses dan simpan keputusan dulu.');
            }

            $s->update(['ttd_dikirim_at' => now()]);

            return back()->with('success', 'Surat dikirim ke ketua untuk ditandatangani.');
        }

        if (! $s->ttd_kembali_at || ! $s->file_surat_resmi) {
            return back()->with('error', 'Scan surat bertanda tangan belum ada.');
        }

        $s->update(['status' => 'diterima', 'diserahkan_at' => now()]);

        return back()->with('success', 'Surat dikirim ke petani. Status pengajuan kini Diterima.');
    }

    public function destroy(SuratSolar $suratSolar): RedirectResponse
    {
        $nama = $suratSolar->nama_pemohon ?? $suratSolar->user->name;

        Storage::disk('public')->delete(array_filter([
            $suratSolar->file_ktp, $suratSolar->file_sku,
            $suratSolar->file_foto_mesin, $suratSolar->file_surat_resmi,
        ]));

        $suratSolar->delete();

        return redirect()->route('admin.surat-solar.index')
            ->with('success', 'Pengajuan "'.$nama.'" dihapus.');
    }
}
