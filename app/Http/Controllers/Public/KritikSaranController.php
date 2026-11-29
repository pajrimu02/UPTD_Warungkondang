<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\KritikSaran;
use Illuminate\Http\Request;

class KritikSaranController extends Controller
{
    public function index()
    {
        $data = KritikSaran::with('user')
            ->latest()
            ->paginate(10);

        $semua = KritikSaran::select('rating', 'kategori', 'status')->get();

        $statistik = [
            'total'       => $semua->count(),
            'rata_rating' => $semua->count() > 0 ? round($semua->avg('rating'), 1) : 5.0,
            'terjawab'    => $semua->where('status', 'ditanggapi')->count(),
            'per_kategori'=> [
                'poktan'      => $semua->where('kategori', 'poktan')->count(),
                'surat'       => $semua->where('kategori', 'surat')->count(),
                'pupuk_solar' => $semua->where('kategori', 'pupuk_solar')->count(),
                'lainnya'     => $semua->where('kategori', 'lainnya')->count(),
            ],
        ];

        return view('public.kritik-saran', compact('data', 'statistik'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'nama_pengirim'  => [$user ? 'nullable' : 'required', 'string', 'max:120'],
            'email_pengirim' => ['nullable', 'email', 'max:120'],
            'kategori'       => ['required', 'in:poktan,surat,pupuk_solar,lainnya'],
            'rating'         => ['required', 'integer', 'min:1', 'max:5'],
            'isi'            => ['required', 'string', 'min:5', 'max:1500'],
        ], [
            'nama_pengirim.required' => 'Nama lengkap wajib diisi.',
            'rating.required'        => 'Silakan pilih penilaian bintang (1–5).',
            'isi.required'           => 'Isi ulasan atau masukan tidak boleh kosong.',
            'isi.min'                => 'Ulasan minimal 5 karakter.',
        ]);

        KritikSaran::create([
            'user_id'        => $user?->id,
            'nama_pengirim'  => $user ? $user->name : trim($validated['nama_pengirim']),
            'email_pengirim' => $user ? $user->email : ($validated['email_pengirim'] ?? null),
            'kategori'       => $validated['kategori'],
            'rating'         => (int) $validated['rating'],
            'isi'            => trim($validated['isi']),
            'status'         => 'baru',
        ]);
 
        return redirect()
            ->route('kritiksaran.publik')
            ->with('success', 'Terima kasih! Ulasan dan penilaian Anda berhasil dipublikasikan.');
    }

    public function balas(Request $request, KritikSaran $kritikSaran)
    {
        abort_unless($request->user() && $request->user()->role === 'admin', 403);

        $validated = $request->validate([
            'tanggapan_admin' => ['required', 'string', 'min:3', 'max:1500'],
        ], [
            'tanggapan_admin.required' => 'Balasan resmi tidak boleh kosong.',
        ]);

        $kritikSaran->update([
            'tanggapan_admin' => trim($validated['tanggapan_admin']),
            'status'          => 'ditanggapi',
            'ditanggapi_pada' => now(),
        ]);

        return redirect()
        ->route('kritiksaran.publik')
        ->with('success', 'Balasan resmi UPTD berhasil dipublikasikan.');
    }
}