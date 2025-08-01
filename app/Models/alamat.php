<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class alamat extends Model
{
    use HasFactory;


    public static function provinsi()
    {
        $cek = DB::table('data_provinsi')
            ->select('namaprovinsi')
            ->get();
        return $cek;
    }
    public static function dataProvinsi()
    {
        $cek = DB::table('data_provinsi')
            ->select('namaprovinsi')
            ->get();

        $arrProv = [];
        foreach ($cek as $a) {
            array_push($arrProv, $a->namaprovinsi);
        }
        return $arrProv;
    }

    public static function dataKabupatenDariProvinsi($provinsi)
    {
        $cek = DB::table('data_kota')
            ->where('namaprovinsi', $provinsi)
            ->select('namakota')
            ->get();

        $arrKab = [];
        foreach ($cek as $a) {
            array_push($arrKab, $a->namakota);
        }
        return $arrKab;
    }
    public static function dataKecamatanDariKabupaten($provinsi, $kabupaten)
    {
        $cek = DB::table('data_kecamatan')
            ->where('namaprovinsi', $provinsi)
            ->where('namakota', $kabupaten)
            ->select('namakecamatan')
            ->get();

        $arrKec = [];
        foreach ($cek as $a) {
            array_push($arrKec, $a->namakecamatan);
        }
        return $arrKec;
    }
}
