<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\KritikSaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KritikSaranUserController extends Controller
{
    public function create(): View
    {
        $riwayat = KritikSaran::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.kritik-saran.create', compact('riwayat'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori' => ['required', 'in:poktan,surat,pupuk_solar,lainnya'],
            'rating'   => ['nullable', 'integer', 'min:1', 'max:5'],
            'isi'      => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'kategori.required' => 'Silakan pilih kategori topik.',
            'isi.required'      => 'Isi kritik atau saran wajib diisi.',
            'isi.min'           => 'Isi masukan minimal 5 karakter.',
        ]);

        KritikSaran::create([
            'user_id'        => $request->user()->id,
            'nama_pengirim'  => $request->user()->name,
            'email_pengirim' => $request->user()->email,
            'kategori'       => $validated['kategori'],
            'rating'         => (int) ($validated['rating'] ?? 5),
            'isi'            => trim($validated['isi']),
            'status'         => 'baru',
        ]);

        return redirect()
            ->route('user.kritiksaran.create')
            ->with('status', 'Terima kasih, ulasan dan masukan Anda sudah terkirim.');
    }
}