<?php

namespace App\Http\Controllers;

use App\Models\fungsi;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('user.dashboard'); // Pastikan view ini ada di resources/views/user/dashboard.blade.php
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/'); // Pastikan view ini ada di resources/views/user/dashboard.blade.php
    }

    public function profile(Request $request)
    {
        $kop = DB::table('users_kops')->where('userId', Auth::id())->count();
        $provinsiData = DB::table('data_provinsi')->get();

        if ($kop == 0) {
            DB::table('users_kops')
                ->insert([
                    'userId' => Auth::id(),
                    'skema' => 'Baru',
                ]);
        }
        $dataKop = DB::table('users_kops')->where('userId', Auth::id())->first();
        $content = view('user.profile', [
            'data' => $dataKop,
            'provinsiData' => $provinsiData
        ])->render();
        return response()->json([
            'status' => 'success',
            'data' => $content
        ]);
    }

    public function submitskema(Request $request)
    {
        try {
            $skema = fungsi::bersihkanInput($request->skema);

            DB::table('users_kops')
                ->where('userId', Auth::id())
                ->update([
                    'skema' => $skema,
                    'step' => 2,
                ]);
            return response()->json(['status' => 'success']);
        } catch (Exception $e) {
            return response()->json(['status' => 'failed']);
        }
    }
    public function submitkopdata(Request $request)
    {

        $nama = fungsi::bersihkanInput($request->nama);
        $alamat = fungsi::bersihkanInput($request->alamat);
        $provinsi = fungsi::bersihkanInput($request->provinsi);
        $kabupaten = fungsi::bersihkanInput($request->kabupaten);
        $kecamatan = fungsi::bersihkanInput($request->kecamatan);
        $kelurahan = fungsi::bersihkanInput($request->kelurahan);

        try {

            DB::table('users_kops')
                ->where('userId', Auth::id())
                ->update([
                    'nama' => strtoupper($nama),
                    'alamat' => $alamat,
                    'provinsi' => $provinsi,
                    'kabupaten' => $kabupaten,
                    'kecamatan' => $kecamatan,
                    'kelurahan' => $kelurahan,
                    'step' => 3,

                ]);


            return response()->json(['status' => 'success']);
        } catch (Exception $e) {
            return response()->json(['status' => 'failed']);
        }


        return response()->json(['status' => 'success']);
    }

    public function submitJenisUsaha(Request $request)
    {

        $request->validate([
            'unit_usaha' => 'required|array|min:1',
            'unit_usaha.*' => 'string',
            'lainnya' => 'nullable|string',

        ], [
            'unit_usaha.required' => 'Wajib pilih minimal satu unit usaha ya',
        ]);

        $unitUsaha = $request->input('unit_usaha');
        $unitLainnya = fungsi::bersihkanInput($request->input('lainnya'));

        $unitSipi = 0;
        $unitGudang = 0;
        $unitToko = 0;
        $unitKlinik = 0;
        $unitApotek = 0;
        $unitTransportasi = 0;

        foreach ($unitUsaha as $usaha) {
            if ($usaha == 'unitSipi') {
                $unitSipi = 1;
            }
            if ($usaha == 'unitGudang') {
                $unitGudang = 1;
            }
            if ($usaha == 'unitToko') {
                $unitToko = 1;
            }
            if ($usaha == 'unitKlinik') {
                $unitKlinik = 1;
            }
            if ($usaha == 'unitApotek') {
                $unitApotek = 1;
            }
            if ($usaha == 'unitTransportasi') {
                $unitTransportasi = 1;
            }
        }

        DB::table('users_kops')
            ->where('userId', Auth::id())
            ->update([
                'unitSipi' => $unitSipi,
                'unitGudang' => $unitGudang,
                'unitToko' => $unitToko,
                'unitKlinik' => $unitKlinik,
                'unitApotek' => $unitApotek,
                'unitTransportasi' => $unitTransportasi,
                'unitLainnya' => $unitLainnya,
            ]);

        $kop =  DB::table('users_kops')->where('userId', Auth::id())->first();
        if ($kop->skema == 'Ready') {
            DB::table('users_kops')
                ->where('userId', Auth::id())
                ->update([
                    'step' => 6,
                    'status' => "SELESAI",
                ]);
        } else {
            DB::table('users_kops')
                ->where('userId', Auth::id())
                ->update([
                    'step' => 4,
                ]);
        }

        return response()->json(['status' => 'success']);
    }

    public function submitberitaacara(Request $request)
    {

        $request->validate([
            'upload1' => 'required|file|mimes:pdf,doc,docx|max:25600',
            'upload2' => 'required|file|mimes:pdf,doc,docx|max:25600',
        ]);

        // Ambil ekstensi asli file
        $ext1 = $request->file('upload1')->getClientOriginalExtension();
        $ext2 = $request->file('upload2')->getClientOriginalExtension();

        // Nama custom + timestamp
        $timestamp = time();
        $filename1 = 'berita_musyawarah_' . uniqid() . '.' . $ext1;
        $filename2 = 'berita_rapat_' . uniqid() . '.' . $ext2;

        try {
            // Simpan file dengan nama baru
            $path1 = $request->file('upload1')->storeAs('dokumen/berita_musyawarah', $filename1, 'public');
            $path2 = $request->file('upload2')->storeAs('dokumen/berita_rapat', $filename2, 'public');

            DB::table('users_kops')
                ->where('userId', Auth::id())
                ->update([
                    'file_musdes' => $filename1,
                    'file_rapat_anggota' =>  $filename2,
                    'step' => 5,
                ]);
            return response()->json(['status' => 'success']);
        } catch (Exception $e) {
            return response()->json(['status' => 'failed']);
        }




        return response()->json(['status' => 'success']);
    }

    public function submitNotaris(Request $request)
    {

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'hp' => 'required|string|max:20',
            'upload1' => 'required|file|mimes:pdf,doc,docx|max:5600',
        ]);

        // Ambil ekstensi asli file
        $ext1 = $request->file('upload1')->getClientOriginalExtension();
        $filename1 = 'kuasa-' . uniqid() . '.' . $ext1;

        try {
            // Simpan file dengan nama baru
            $path1 = $request->file('upload1')->storeAs('dokumen/kuasa', $filename1, 'public');

            DB::table('users_kops')
                ->where('userId', Auth::id())
                ->update([
                    'namaKuasa' => fungsi::bersihkanInput($request->nama),
                    'emailKuasa' => fungsi::bersihkanInput($request->email),
                    'hpKuasa' => fungsi::bersihkanInput($request->hp),
                    'fileKuasa' => $filename1,
                    'status' => 'SELESAI',
                    'step' => 6,
                ]);
            return response()->json(['status' => 'success']);
        } catch (Exception $e) {
            return response()->json(['status' => 'failed']);
        }




        return response()->json(['status' => 'success']);
    }




    public function layananAktif(Request $request)
    {
        $content = view('user.layananAktif')->render();
        return response()->json([
            'status' => 'success',
            'data' => $content
        ]);
    }

    public function produkSoftware(Request $request)
    {
        $produk = DB::table('produks')
            ->where('kategori', 'software')
            ->get();

        $content = view('user.produkSoftware', [
            'produk' => $produk
        ])->render();
        return response()->json([
            'status' => 'success',
            'data' => $content
        ]);
    }

    public function pelatihan(Request $request)
    {
        $content = view('user.pelatihan')->render();
        return response()->json([
            'status' => 'success',
            'data' => $content
        ]);
    }

    public function pengaturan(Request $request)
    {
        $content = view('user.pengaturan')->render();
        return response()->json([
            'status' => 'success',
            'data' => $content
        ]);
    }
}
