<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Poktan;
use App\Models\SuratPupuk;
use App\Models\SuratSolar;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $role = Auth::user()->role;
        $bulan = now()->month;
        $tahun = now()->year;

        if ($role === 'kepala') {
            // KHUSUS KEPALA UPTD: SK Pengukuhan Poktan yang menunggu & sudah TTD
            $menungguPoktan = Poktan::where('status', 'disetujui')
                ->whereNotNull('ttd_dikirim_at')
                ->whereNull('ttd_kembali_at')
                ->count();

            $selesaiPoktan = Poktan::where('status', 'disetujui')
                ->whereNotNull('ttd_kembali_at')
                ->count();

            $ditolakPoktan = Poktan::where('status', 'ditolak')->count();

            $diterimaBulanIni = Poktan::where('status', 'disetujui')
                ->whereNotNull('ttd_kembali_at')
                ->whereMonth('ttd_kembali_at', $bulan)
                ->whereYear('ttd_kembali_at', $tahun)
                ->count();

            $ditolakBulanIni = Poktan::where('status', 'ditolak')
                ->whereMonth('updated_at', $bulan)
                ->whereYear('updated_at', $tahun)
                ->count();

            $antreanTerbaru = Poktan::with(['desa', 'pengaju'])
                ->where('status', 'disetujui')
                ->whereNotNull('ttd_dikirim_at')
                ->whereNull('ttd_kembali_at')
                ->latest('ttd_dikirim_at')
                ->take(5)
                ->get();

            return view('ketua.dashboard', [
                'role' => $role,
                'menungguPoktan' => $menungguPoktan,
                'selesaiPoktan' => $selesaiPoktan,
                'ditolakPoktan' => $ditolakPoktan,
                'sudahTtdBulanIni' => $diterimaBulanIni,
                'diterimaBulanIni' => $diterimaBulanIni,
                'ditolakBulanIni' => $ditolakBulanIni,
                'menungguTtd' => $menungguPoktan,
                'menungguSolar' => 0,
                'menungguPupuk' => 0,
                'selesaiSolar' => 0,
                'selesaiPupuk' => 0,
                'antreanTerbaru' => $antreanTerbaru,
                'solarTerbaru' => collect(),
                'pupukTerbaru' => collect(),
            ]);
        }

        // KHUSUS KETUA SUB BAG TU: Surat Rekomendasi BBM (Solar) & Pupuk
        $menungguSolar = SuratSolar::where('status', 'diproses')->count();
        $menungguPupuk = SuratPupuk::where('status', 'diproses')->count();
        $selesaiSolar = SuratSolar::where('status', 'diterima')->count();
        $selesaiPupuk = SuratPupuk::where('status', 'diterima')->count();

        $diterimaBulanIni = SuratSolar::where('status', 'diterima')
            ->whereMonth('updated_at', $bulan)
            ->whereYear('updated_at', $tahun)
            ->count()
            + SuratPupuk::where('status', 'diterima')
                ->whereMonth('updated_at', $bulan)
                ->whereYear('updated_at', $tahun)
                ->count();

        $ditolakBulanIni = SuratSolar::where('status', 'ditolak')
            ->whereMonth('updated_at', $bulan)
            ->whereYear('updated_at', $tahun)
            ->count()
            + SuratPupuk::where('status', 'ditolak')
                ->whereMonth('updated_at', $bulan)
                ->whereYear('updated_at', $tahun)
                ->count();

        $solarTerbaru = SuratSolar::with('user')->where('status', 'diproses')->latest()->take(5)->get();
        $pupukTerbaru = SuratPupuk::with('user')->where('status', 'diproses')->latest()->take(5)->get();

        return view('ketua.dashboard', [
            'role' => $role,
            'menungguSolar' => $menungguSolar,
            'menungguPupuk' => $menungguPupuk,
            'selesaiSolar' => $selesaiSolar,
            'selesaiPupuk' => $selesaiPupuk,
            'sudahTtdBulanIni' => $diterimaBulanIni,
            'diterimaBulanIni' => $diterimaBulanIni,
            'ditolakBulanIni' => $ditolakBulanIni,
            'menungguTtd' => $menungguSolar + $menungguPupuk,
            'menungguPoktan' => 0,
            'selesaiPoktan' => 0,
            'ditolakPoktan' => 0,
            'antreanTerbaru' => collect(),
            'solarTerbaru' => $solarTerbaru,
            'pupukTerbaru' => $pupukTerbaru,
        ]);
    }
}