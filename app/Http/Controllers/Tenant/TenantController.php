<?php

namespace App\Http\Controllers\Tenant;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{


    public function index()
    {
        //cek apakah sudah bayar/belum kalo belum arahkan ke suspend mode.

        //Mempersiapkan Data Utama
        DB::table('params')->insertOrIgnore([
            'key' => 'APP_NAME',
            'value' => 'Tenant Site DFF',
        ]);

        $site = DB::table('params')->where('key','APP_NAME')->first();



        return view('tenant.dashboard',[
            'site'=>$site
        ]); // Pastikan view ini ada di resources/views/admin/dashboard.blade.php
    }
}
