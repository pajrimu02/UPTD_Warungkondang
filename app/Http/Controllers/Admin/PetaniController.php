<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Controller;
use App\Models\Poktan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PetaniController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'user')->with('poktan')->latest();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('nik', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('no_hp', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('aktif', $request->status === 'aktif');
        }

        return view('admin.petani.index', [
            'petanis' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function edit(User $user): View
    {
        abort_unless($user->role === 'user', 404);

        return view('admin.petani.edit', [
            'petani'   => $user,
            'poktans'  => Poktan::orderBy('nama_kelompok')->get(),
            'konsumen' => RegisteredUserController::KONSUMEN,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'user', 404);

        $validated = $request->validate([
            'name'              => ['required', 'string', 'max:120'],
            'email'             => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'nik'               => ['nullable', 'digits:16', Rule::unique('users', 'nik')->ignore($user->id)],
            'no_hp'             => ['nullable', 'string', 'max:25'],
            'alamat'            => ['nullable', 'string', 'max:500'],
            'poktan_id'         => ['nullable', 'exists:poktans,id'],
            'konsumen_pengguna' => ['nullable', 'string', 'max:50'],
            'jenis_usaha'       => ['nullable', 'string', 'max:120'],
            'nama_kapal'        => ['nullable', 'string', 'max:120'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.petani.index')
            ->with('success', 'Biodata akun petani berhasil diperbarui.');
    }

    public function ubahStatus(User $user): RedirectResponse
    {
        abort_unless($user->role === 'user', 404);

        $user->aktif = ! (bool) $user->aktif;
        $user->save();

        $label = $user->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun petani {$user->name} berhasil {$label}.");
    }

    public function formResetPassword(User $user): View
    {
        abort_unless($user->role === 'user', 404);

        return view('admin.petani.reset-password', [
            'petani' => $user,
        ]);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'user', 404);

        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min'       => 'Password baru minimal 8 karakter.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.petani.index')
            ->with('success', "Password baru untuk {$user->name} berhasil disimpan.");
    }
}