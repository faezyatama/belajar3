<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        DB::table('produks')
            ->insert([
                'namaProduk' => 'Pelatihan tata kelola kelembagaan',
                'keterangan' => 'Kelembagaan, Tata kelola simpanan pokok, wajib, sukarela, Unit modal Penyertaan (UMP) dan SHU',
                'kategori' => 'pelatihan',
                'quantity' => '1',
                'satuan' => 'pax',
                'hargaUmum' => 20000,
                'hargaPrivate' => 100000,
                'diskon' => 0,
                'images' => 'training.png',
            ]);

        DB::table('produks')
            ->insert([
                'namaProduk' => 'Pelatihan tata kelola keuangan',
                'keterangan' => 'Pengkodean akun, Aset lancar, Aset tidak lancar, Hutang piutang, Modal, Transaksi Konsolidasi dan Pelaporan',
                'kategori' => 'pelatihan',
                'quantity' => '1',
                'satuan' => 'pax',
                'hargaUmum' => 20000,
                'hargaPrivate' => 100000,
                'diskon' => 0,
                'images' => 'training.png',
            ]);


        //-------------------PRODUK SOFTWARE

        DB::table('produks')
            ->insert([
                'namaProduk' => 'Sistem Inti Koperasi',
                'keterangan' => 'Sistem Inti + Kelembagaan + Akuntansi + UMP',
                'kategori' => 'software',
                'quantity' => '1',
                'satuan' => 'pax',
                'hargaUmum' => 499000,
                'hargaPrivate' => 499000,
                'diskon' => 0,
                'images' => 'coreSystem.png',
            ]);

        DB::table('produks')
            ->insert([
                'namaProduk' => 'Sistem POS',
                'keterangan' => 'Sistem Toko untuk Penjualan dan Pembelian',
                'kategori' => 'software',
                'quantity' => '1',
                'satuan' => 'pax',
                'hargaUmum' => 199000,
                'hargaPrivate' => 199000,
                'diskon' => 0,
                'images' => 'pos.png',
            ]);

        //---------daftar bank
 

        DB::table('banks')
            ->insert([
                'kode' => 'bca',
                'namaBank' => 'Bank BCA',
                'norek' => '958-0000-000',
                'atasNama' => 'Sasuka Online Indonesia',
                'status' => 'aktif',
                'images' => 'bca.png',
            ]);
        DB::table('banks')
            ->insert([
                'kode' => 'bri',
                'namaBank' => 'Bank BRI',
                'norek' => '1100-000958-0000-000',
                'atasNama' => 'Sasuka Online Indonesia',
                'status' => 'aktif',
                'images' => 'bri.png',
            ]);
        DB::table('banks')
            ->insert([
                'kode' => 'mandiri',
                'namaBank' => 'Bank Mandiri',
                'norek' => '154-00-0000-000',
                'atasNama' => 'Sasuka Online Indonesia',
                'status' => 'aktif',
                'images' => 'mandiri.png',
            ]);
        DB::table('banks')
            ->insert([
                'kode' => 'bni',
                'namaBank' => 'Bank BNI',
                'norek' => '9000-0000-000',
                'atasNama' => 'Sasuka Online Indonesia',
                'status' => 'aktif',
                'images' => 'bni.png',
            ]);
        DB::table('banks')
            ->insert([
                'kode' => 'qris',
                'namaBank' => 'QRIS',
                'norek' => '0000-0000-000',
                'atasNama' => 'Sasuka Online Indonesia',
                'status' => 'aktif',
                'images' => 'qris.png',
            ]);
    }
}
