<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\alamat;
use App\Models\simpanan;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class alamatC extends Controller
{

    public function dataProvinsi(Request $request)
    {
        $prov = alamat::dataProvinsi(); 
        return response()->json([
            'provinsi' =>  $prov,
        ]);
    }
    public function provinsiTerpilih(Request $request)
    {
        $request->validate([
            'provinsi' => ['max:50', "regex:/^[ A-Za-z0-9_.,()@&+:\/.-]+$/"],
        ]);

        $provinsi = $request->provinsi;
        $kabupaten = alamat::dataKabupatenDariProvinsi($provinsi);
        return response()->json([
            'status' => 'success',
            'kabupaten' =>  $kabupaten,
        ]);
    }

    public function kabupatenTerpilih(Request $request)
    {
        $request->validate([
            'provinsi' => ['max:50', "regex:/^[ A-Za-z0-9_.,()@&+:\/.-]+$/"],
            'kabupaten' => ['max:50', "regex:/^[ A-Za-z0-9_.,()@&+:\/.-]+$/"],
        ]);

        $provinsi = $request->provinsi;
        $kabupaten = $request->kabupaten;
        $kecamatan = alamat::dataKecamatanDariKabupaten($provinsi, $kabupaten);
        return response()->json([
            'status' => 'success',
            'kecamatan' => $kecamatan,
        ]);
    }
}
