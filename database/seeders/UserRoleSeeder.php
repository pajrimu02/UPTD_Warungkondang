<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $users = [
            // 1. Kepala UPTD Pelayanan Pertanian Warungkondang
            [
                'email' => 'kepala@uptd-warungkondang.test',
                'name' => 'Yani Hendriani, S.P.',
                'nik' => '3203025408750001',
                'no_hp' => '081220110001',
                'alamat' => 'Kantor UPTD Pelayanan Pertanian, Kec. Warungkondang, Kab. Cianjur',
                'role' => 'kepala',
                'aktif' => true,
            ],

            // 2. Kepala Sub Bagian Tata Usaha (Kasubbag TU)
            [
                'email' => 'kasubbag@uptd-warungkondang.test',
                'name' => 'Jamaludin Murdani, S.P.',
                'nik' => '3203022111880002',
                'no_hp' => '081220110002',
                'alamat' => 'Kantor UPTD Pelayanan Pertanian, Kec. Warungkondang, Kab. Cianjur',
                'role' => 'ketua',
                'aktif' => true,
            ],

            // 3. Staf / Admin UPTD
            [
                'email' => 'admin@uptd-warungkondang.test',
                'name' => 'Rudi Hartono, A.Md.',
                'nik' => '3203021505920003',
                'no_hp' => '081220110003',
                'alamat' => 'Kp. Jambudipa RT 02/RW 01, Desa Jambudipa, Kec. Warungkondang, Kab. Cianjur',
                'role' => 'admin',
                'aktif' => true,
            ],

            // 4–8. Akun Petani (5 Orang dengan data lengkap)
            [
                'email' => 'asep.sunandar@petani.test',
                'name' => 'Asep Sunandar',
                'nik' => '3203021004800001',
                'no_hp' => '085721000001',
                'alamat' => 'Kp. Jambudipa RT 01/RW 02, Desa Jambudipa, Kec. Warungkondang, Kab. Cianjur',
                'role' => 'user',
                'aktif' => true,
            ],
            [
                'email' => 'dede.suparman@petani.test',
                'name' => 'Dede Suparman',
                'nik' => '3203021407830002',
                'no_hp' => '085721000002',
                'alamat' => 'Kp. Ciwalen RT 03/RW 01, Desa Ciwalen, Kec. Warungkondang, Kab. Cianjur',
                'role' => 'user',
                'aktif' => true,
            ],
            [
                'email' => 'ujang.ruhimat@petani.test',
                'name' => 'Ujang Ruhimat',
                'nik' => '3203022209850003',
                'no_hp' => '085721000003',
                'alamat' => 'Kp. Bunisari RT 02/RW 04, Desa Bunisari, Kec. Warungkondang, Kab. Cianjur',
                'role' => 'user',
                'aktif' => true,
            ],
            [
                'email' => 'siti.rokayah@petani.test',
                'name' => 'Siti Rokayah',
                'nik' => '3203025803880004',
                'no_hp' => '085721000004',
                'alamat' => 'Kp. Cikaroya RT 01/RW 03, Desa Cikaroya, Kec. Warungkondang, Kab. Cianjur',
                'role' => 'user',
                'aktif' => true,
            ],
            [
                'email' => 'endang.kurnia@petani.test',
                'name' => 'Endang Kurnia',
                'nik' => '3203020512790005',
                'no_hp' => '085721000005',
                'alamat' => 'Kp. Tegallega RT 04/RW 02, Desa Tegallega, Kec. Warungkondang, Kab. Cianjur',
                'role' => 'user',
                'aktif' => true,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => $password,
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}
