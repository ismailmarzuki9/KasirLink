<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;

class CreateUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = [
            [
               'name'=>'Admin',
               'email'=>'admin@gmail.com',
               'role_user'=> 'admin',
            //    'kode_toko'=>'',
               'password'=> bcrypt('admin123'),
            ],
            [
               'name'=>'Admin2',
               'email'=>'admin2@gmail.com',
               'role_user'=> 'admin',
            //    'kode_toko'=>'',
               'password'=> bcrypt('admin123'),
            ],
            [
               'name'=>'Super_Dev',
               'email'=>'mailzuki1807@gmail.com',
               'role_user'=> 'admin',
            //    'kode_toko'=>'',
               'password'=> bcrypt('P2sw0rd'),
            ],
            // [
            //    'name'=>'Ayu Mahjong',
            //    'email'=>'kasir1@gmail.com',
            //    'role_user'=> 'kasir',
            //    'kode_toko'=>'T002',
            //    'password'=> bcrypt('admin123'),
            // ],
            // [
            //    'name'=>'Randi Boti',
            //    'email'=>'kasir2@gmail.com',
            //    'role_user'=> 'kasir',
            //    'kode_toko'=>'T003',
            //    'password'=> bcrypt('admin123'),
            // ],
            // [
            //    'name'=>'Maharani Sito',
            //    'email'=>'kasir3@gmail.com',
            //    'role_user'=> 'kasir',
            //    'kode_toko'=>'T003',
            //    'password'=> bcrypt('admin123'),
            // ],
            // [
            //    'name'=>'gudang',
            //    'email'=>'gudang@gmail.com',
            //    'role_user'=> 'gudang',
            //    'password'=> bcrypt('admin123'),
            // ],
        ];
        // foreach ($users as $user) {
        //     if ($user['role_user'] === 'kasir') {
        //         $user['id_karyawan'] = 'IDKAR' . now()->format('Ymd') . Str::random(5);
        //     }

        //     $user['id'] = (string) Str::uuid(); // tambahkan ini agar UUID tetap konsisten

        //     User::create($user);
        // }

        foreach ($users as $key => $user) {
            User::create($user);
        }
    }
}
