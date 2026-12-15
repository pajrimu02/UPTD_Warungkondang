<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class GaleriController extends Controller
{
    public function foto()
    {
        $data = collect();

        return view('public.galeri-foto', compact('data'));
    }

    public function video()
    {
        $data = collect();

        return view('public.galeri-video', compact('data'));
    }
}