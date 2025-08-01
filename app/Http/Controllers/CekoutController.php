<?php

namespace App\Http\Controllers;

use App\Models\fungsi;
use App\Models\Penjualan;
use App\Models\Tenant;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CekoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function tambahKeKeranjang(Request $request)
    {
        $produk = DB::table('produks')->where('id', $request->id)->first();
        $jumlah = 1;
        $total = $jumlah * ($produk->hargaUmum - $produk->diskon);
        DB::table('keranjangs')
            ->updateOrInsert([
                'userId' => Auth::id(),
                'produkId' => $produk->id,
            ], [
                'userId' => Auth::id(),
                'kategori' => $produk->kategori,
                'produkId' => $produk->id,
                'jumlah' => DB::raw('jumlah + 1'),
                'satuan' => $produk->satuan,
                'harga' => $produk->hargaUmum,
                'diskon' => $produk->diskon,
                'total' => DB::raw('total + ' . $total),
            ]);

        $software = DB::table('keranjangs as a')
            ->join('produks as b', 'b.id', 'a.produkId')
            ->where('a.userId', Auth::id())
            ->where('a.kategori', 'software')
            ->select('a.*', 'b.namaProduk', 'b.images')
            ->get();
        $pelatihan =  DB::table('keranjangs as a')
            ->join('produks as b', 'b.id', 'a.produkId')
            ->where('a.userId', Auth::id())
            ->where('a.kategori', 'pelatihan')
            ->select('a.*', 'b.namaProduk', 'b.images')

            ->get();
        $total = DB::table('keranjangs')
            ->where('userId', Auth::id())
            ->count();

        $tabel = view('user.keranjang', [
            'software' => $software,
            'pelatihan' => $pelatihan
        ])->render();

        return response()->json([
            'status' => 'success',
            'data' => $tabel,
            'total' => $total
        ]);
    }

    public function hapusKeranjang(Request $request)
    {

        DB::table('keranjangs')
            ->where('userId', Auth::id())
            ->where('id', $request->id)
            ->delete();

        $software = DB::table('keranjangs as a')
            ->join('produks as b', 'b.id', 'a.produkId')
            ->where('a.userId', Auth::id())
            ->where('a.kategori', 'software')
            ->select('a.*', 'b.namaProduk', 'b.images')
            ->get();
        $pelatihan =  DB::table('keranjangs as a')
            ->join('produks as b', 'b.id', 'a.produkId')
            ->where('a.userId', Auth::id())
            ->where('a.kategori', 'pelatihan')
            ->select('a.*', 'b.namaProduk', 'b.images')

            ->get();
        $total = DB::table('keranjangs')
            ->where('userId', Auth::id())
            ->count();

        $tabel = view('user.keranjang', [
            'software' => $software,
            'pelatihan' => $pelatihan
        ])->render();

        return response()->json([
            'status' => 'success',
            'data' => $tabel,
            'total' => $total
        ]);
    }

    public function loadKeranjang(Request $request)
    {

        $prosesCekout = DB::table('penjualans')
            ->where('userId', Auth::id())
            ->where('status', 'request')
            ->count();
        if ($prosesCekout > 0) {
            $dataPenjualan = Penjualan::where('userId', Auth::id())
                ->where('status', 'request')
                ->orderByDesc('id')
                ->first();
            $tabel = view('user.tampilkanrekOrQris', [
                'dataPenjualan' => $dataPenjualan,
            ])->render();
            $total = 1;
        } else {
            $software = DB::table('keranjangs as a')
                ->join('produks as b', 'b.id', 'a.produkId')
                ->where('a.userId', Auth::id())
                ->where('a.kategori', 'software')
                ->select('a.*', 'b.namaProduk', 'b.images')
                ->get();
            $pelatihan =  DB::table('keranjangs as a')
                ->join('produks as b', 'b.id', 'a.produkId')
                ->where('a.userId', Auth::id())
                ->where('a.kategori', 'pelatihan')
                ->select('a.*', 'b.namaProduk', 'b.images')

                ->get();
            $total = DB::table('keranjangs')
                ->where('userId', Auth::id())
                ->count();

            $tabel = view('user.keranjang', [
                'software' => $software,
                'pelatihan' => $pelatihan
            ])->render();
        }

        return response()->json([
            'status' => 'success',
            'data' => $tabel,
            'total' => $total
        ]);
    }

    public function kirimRequestBayar(Request $request)
    {
        //cek apakah sudah punya akun koperasi
        $cek = DB::table('tenants')->where('userId', Auth::id())->count();
        if ($cek == 0) {
            $provinsiData = DB::table('data_provinsi')->get();
            $tabel = view('user.daftarkanKoperasi', [
                'provinsiData' => $provinsiData
            ])->render();
        } else {
            $bank = DB::table('banks')
                ->where('status', 'aktif')
                ->get();

            $tabel = view('user.payment', [
                'bank' => $bank
            ])->render();
        }

        //-------------------

        return response()->json([
            'status' => 'success',
            'data' => $tabel,
        ]);
    }

    public function daftarkanKoperasiDanBayar(Request $request)
    {


        //cek apakah sudah punya akun koperasi
        $domains = preg_replace('/[^a-z0-9-]/', '', strtolower(str_replace(' ', '', $request->domainKoperasi)));

        $cek = DB::table('tenants')->where('userId', Auth::id())->count();
        if ($cek == 0) {
            //cek apakah domain ini sudah ada
            $ten = DB::table('tenants')
                ->where('id', $domains)
                ->count();
            if ($ten > 0) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Nama Sub Domain atau Nama Desa Sudah terdaftar'
                ]);
            }

            //tambahkan ke tempt_data_koperasi
            DB::table('temp_data_koperasis')
                ->updateOrInsert([
                    'userId' => Auth::id(),
                ], [
                    'nama' => $request->namaKoperasi,
                    'domain' => $domains,
                    'alamat' => $request->alamatKoperasi,
                    'hp' => $request->hpKoperasi,
                    'provinsi' => $request->provinsiNow,
                    'kabupaten' => $request->kabupatenNow,
                    'kecamatan' => $request->kecamatanNow,
                ]);
        }

        $bank = DB::table('banks')
            ->where('status', 'aktif')
            ->get();

        $tabel = view('user.payment', [
            'bank' => $bank
        ])->render();
        //-------------------

        return response()->json([
            'status' => 'success',
            'data' => $tabel,
        ]);
    }

    public function tampilkanRekeningPembayaran(Request $request)
    {
        DB::beginTransaction();
        try {
            $pilihan = fungsi::bersihkanInput($request->pilihan);
            //pindahkan ke penjualan
            $nominal = DB::table('keranjangs')
                ->where('userId', Auth::id())
                ->sum('total');
            $diskon = DB::table('keranjangs')
                ->where('userId', Auth::id())
                ->sum('diskon');

            $kode = 'PJ-' . fungsi::randomString(10);
            $penjualanID =  DB::table('penjualans')
                ->insertGetId([
                    'tanggal' => date('Y-m-d H:i:s'),
                    'kode' => $kode,
                    'userId' => Auth::id(),
                    'harga_total' => $nominal,
                    'diskon_total' => $diskon,
                    'penjualan_total' => $nominal,
                    'metodeBayar' =>  $pilihan,
                    'buktiTransfer' => '',
                    'status' => 'request',

                ]);

            $keranjang = DB::table('keranjangs')
                ->where('userId', Auth::id())
                ->get();


            foreach ($keranjang as $a) {
                DB::table('penjualan_details')
                    ->insert([
                        'tanggal' => date('Y-m-d H:i:s'),
                        'penjualanId' => $penjualanID,
                        'produkId' => $a->produkId,
                        'quantity' => $a->jumlah,
                        'harga' => $a->harga,
                        'diskon' =>  $a->diskon,
                        'total' =>  $a->total,
                    ]);
            }
            //HAPUS KERANJANG
            DB::table('keranjangs')
                ->where('userId', Auth::id())
                ->delete();

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }

        //------------------GENERATE QRIS ATAU PEMBAYARAN MANUAL

        if ($pilihan == 'qris') {
        } else {
            $bank = DB::table('banks')
                ->where('kode', $pilihan)
                ->first();
        }
        //------------------GENERATE QRIS ATAU PEMBAYARAN MANUAL
        //-------------------END
        $dataPenjualan = Penjualan::find($penjualanID);

        $tabel = view('user.tampilkanrekOrQris', [
            'dataPenjualan' => $dataPenjualan,
        ])->render();

        return response()->json([
            'status' => 'success',
            'data' => $tabel,
        ]);
    }
    public function cekPembayaran(Request $request)
    {

        //PROSES PEMBUATAN TENANT
        $domains = 'kopdesa';
        $tenant = Tenant::create([
            'id' => $domains,
            'data' => [
                'userId' => Auth::id(),
                'nama' => Auth::user()->name,
                'alamat' => 'Alamat',
                'provinsi' => 'Papua',
                'kabupaten' => 'Jayapura',
                'kecamatan' => 'Abeputa',
                'phone_number' => '0812156456',
            ],

        ]);

        DB::table('tenants')
            ->where('id', $domains)
            ->update([
                'userId' => Auth::id(),
                'nama' => Auth::user()->name,
                'alamat' => 'Alamat',
                'provinsi' => 'Papua',
                'kabupaten' => 'Jayapura',
                'kecamatan' => 'Abeputa',
                'phone_number' => '0812156456',
            ]);


        $tenant->domains()->create([
            'domain' => $domains . '.' . env('APP_CENTRAL_DOMAIN')
        ]);

        $tabel = view('user.pembayaranBerhasil')->render();
        return response()->json([
            'status' => 'success',
            'data' => $tabel,
        ]);
    }
    public function batalkanTransfer(Request $request)
    {

        DB::table('penjualans')
            ->where('userId', Auth::id())
            ->where('status', 'request')
            ->update([
                'status' => 'failed'
            ]);
        return response()->json([
            'status' => 'success',
        ]);
    }
}
