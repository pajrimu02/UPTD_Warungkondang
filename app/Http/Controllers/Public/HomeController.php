<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Edukasi;
use App\Models\Pelayanan;
use App\Models\StokKuota;

class HomeController extends Controller
{
    public function index()
    {
        $daftarLayanan = Pelayanan::where('aktif', true)->orderBy('urutan')->get();
        $infoTerbaru = StokKuota::latest()->get();
        $edukasiTerbaru = Edukasi::latest()->get();

        return view('public.home', compact('daftarLayanan', 'infoTerbaru', 'edukasiTerbaru'));
    }

    public function tentangKami()
    {
        return view('public.tentang');
    }

    public function hubungiKami()
    {
        return view('public.hubungi');
    }
}
