<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public const KONSUMEN = [
        'usaha_mikro' => 'Usaha Mikro',
        'usaha_pertanian' => 'Usaha Pertanian',
        'usaha_perikanan' => 'Usaha Perikanan',
        'transportasi_motor_tempel' => 'Transportasi Motor Tempel',
        'pelayanan_umum' => 'Pelayanan Umum',
    ];

    public function create(): View
    {
        return view('auth.register', ['konsumen' => self::KONSUMEN]);
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $perluKapal = in_array($request->input('konsumen_pengguna'), ['usaha_perikanan', 'transportasi_motor_tempel'], true);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'nik' => ['required', 'digits:16', 'unique:users,nik'],
            'no_hp' => ['required', 'string', 'max:15', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'alamat' => ['required', 'string', 'min:5', 'max:500'],
            'konsumen_pengguna' => ['required', Rule::in(array_keys(self::KONSUMEN))],
            'jenis_usaha' => ['required', 'string', 'max:100'],
            'nama_kapal' => [
                'nullable',
                Rule::requiredIf($perluKapal),
                'string',
                'max:100',
            ],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus tepat 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar pada akun lain.',
            'no_hp.required' => 'Nomor HP/WA wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 15 karakter.',
            'no_hp.regex' => 'Format No. HP tidak valid (contoh: 081234567890).',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'alamat.min' => 'Alamat terlalu singkat, lengkapi kampung/desa.',
            'konsumen_pengguna.required' => 'Pilih kategori konsumen pengguna.',
            'konsumen_pengguna.in' => 'Kategori konsumen pengguna tidak valid.',
            'jenis_usaha.required' => 'Jenis usaha wajib diisi.',
            'nama_kapal.required' => 'Nama kapal wajib diisi untuk sektor usaha perikanan / motor tempel.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'nik' => $data['nik'],
            'no_hp' => $data['no_hp'],
            'alamat' => $data['alamat'],
            'konsumen_pengguna' => $data['konsumen_pengguna'],
            'jenis_usaha' => $data['jenis_usaha'],
            'nama_kapal' => $perluKapal ? ($data['nama_kapal'] ?? null) : null,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'aktif' => true,
        ]);

        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('status', 'Pendaftaran akun berhasil! Silakan masuk menggunakan email dan password Anda.');
    }
}