<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        DB::table('users')->insert([
            'name' => 'Super Admin',
            'email' => 'sa@dcn-indonesia.com',  
            'domain' => 'dcn-indonesia.com',  
            'password' => Hash::make('Dcnok051120'), 
            'role' => 'admin',
            'upline' => 1,
            'kodePromosi' => 'SSADMIN',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        DB::table('users')->where('email', 'sa@dcn-indonesia.com')->delete();
    }
};

