<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // DB::table('users')->updateOrInsert(
        //     ['email' => 'sa@dcn-indonesia.com'], // Pastikan tidak duplikasi
        //     [
        //         'name' => 'Super Admin',
        //         'password' => Hash::make('Dcnok051120'), // Ganti password yang aman
        //         'role' => 'admin',
        //         'kodePromosi' => 'SSADMIN',
        //         'upline' => 1,
        //         'domain' => 'kopdesa.online',
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]
        // );
    }
}
