<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Stancl\Tenancy\Database\Models\Tenant;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class TenantDatabaseSeeder extends Seeder
{
    public function run()
    {
        // Ambil semua tenant
        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            // Inisialisasi tenancy agar koneksi berpindah ke database tenant
            tenancy()->initialize($tenant);

            try {
                // Masukkan data ke tabel "params" di database tenant
                DB::table('params')->insertOrIgnore([
                    'key' => 'APP_NAME',
                    'value' => 'Tenant Site DFF',
                ]);
            } catch (QueryException $e) {
                // Tangani exception jika terjadi kesalahan saat query
                Log::error("Error inserting data for tenant {$tenant->id}: " . $e->getMessage());
            }

            // Akhiri tenancy agar tidak konflik dengan tenant lain
            tenancy()->end();
        }
    }
}