<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function show(): View
    {
        $user = auth()->user()->load('poktanAnggota.poktan.desa');

        return view('user.profil.show', [
            'user' => $user,
            'poktanAktif' => $user->poktanDisetujui(),
        ]);
    }

    public function edit(): View
    {
        $user = auth()->user();

        return view('user.profil.edit', [
            'user' => $user,
            'poktanAktif' => $user->poktanDisetujui(),
            'konsumen' => RegisteredUserController::KONSUMEN,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id_users, 'id_users')],
            'nik' => ['nullable', 'digits:16', Rule::unique('users', 'nik')->ignore($user->id_users, 'id_users')],
            'no_hp' => ['nullable', 'string', 'max:15', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'konsumen_pengguna' => ['nullable', Rule::in(array_keys(RegisteredUserController::KONSUMEN))],
            'jenis_usaha' => ['nullable', 'string', 'max:100'],
            'nama_kapal' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'nik.digits' => 'NIK harus tepat 16 digit angka.',
            'nik.unique' => 'NIK sudah dipakai akun lain.',
            'no_hp.regex' => 'Format No. HP tidak valid (contoh: 081234567890).',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user->name = trim($validated['name']);
        $user->email = trim($validated['email']);
        $user->nik = $validated['nik'] ?? null;
        $user->no_hp = $validated['no_hp'] ?? null;
        $user->alamat = $validated['alamat'] ?? null;
        $user->konsumen_pengguna = $validated['konsumen_pengguna'] ?? null;
        $user->jenis_usaha = $validated['jenis_usaha'] ?? null;
        $user->nama_kapal = in_array($user->konsumen_pengguna, ['usaha_perikanan', 'transportasi_motor_tempel'], true)
            ? ($validated['nama_kapal'] ?? null)
            : null;

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('user.profil')
            ->with('status', 'Profil berhasil diperbarui.');
    }
}