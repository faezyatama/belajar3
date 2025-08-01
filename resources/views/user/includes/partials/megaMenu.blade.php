<div class="dropdown mega-menu d-none d-md-block">
    <a onclick="cekPINTersedia()" href="#" class="btn text-muted dropdown-toggle mr-3" id="dropdownMegaMenuButton"
        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pembayaran & Pembelian</a>
    <div class="dropdown-menu text-left" aria-labelledby="dropdownMenuButton">
        <div class="row m-0">
            <div class="col-md-4 p-4 bg-img">
                <h2 class="title">Pembayaran & <br> Pembelian</h2>
                <p>Menu ini memungkinkan kamu melakukan transaksi Finansial seperti pengisian Pulsa, Pembayaran
                    Listrik dan pembelian berbagai voucher Emoney</p>
                <p>Nikmati kemudahan bertransaksi bersama {{env('APP_NAME','Kami.')}}.</p>

                <div id="PINBelumAda" style="display:none;">
                    <p class="mb-4">Lengkapi keamanan akun kamu dengan membuat PIN (Personal Identification Number)
                    </p>
                    <a onclick="loadMenu('/anggota/aktifkanPIN')"
                        class="btn btn-lg btn-rounded btn-outline-warning">Aktifkan PIN
                        !</a>
                </div>

                     <p class="mb-4">Untuk menjalankan fitur ini kamu diwajibkan menggunakan Autentikasi 2 Faktor
                        (2FA)</p>
                    <a href="/account/2fa/enable" class="btn btn-lg btn-rounded btn-outline-warning">Aktifkan 2FA
                        !</a>
             </div>
            <div class="col-md-7 p-4">
                <p class="text-primary text--cap border-bottom-primary d-inline-block">Layanan Transaksi
                    Finansial</p>
                <div class="menu-icon-grid w-auto p-0">
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiPulsa')" ><i class="i-Credit-Card"></i> Pulsa HP</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiToken')" ><i class="i-Power-2"></i> Token PLN</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiEmoney')" ><i class="i-ID-Card"></i> E-Emoney</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiGame')" ><i class="i-Video-Game-Controller"></i> Game</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiTV')" ><i class="i-TV"></i> Voucher TV</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiBPJS')" ><i class="i-Ambulance"></i> BPJS</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiPDAM')" ><i class="i-Drop"></i> PDAM</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiPLNPasca')" ><i class="i-Power-3"></i> PLN Pasca</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiPBB')" ><i class="i-Shop-4"></i> PBB</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiInternet')" ><i class="i-Internet-2"></i> Internet</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiHPPasca')" ><i class="i-Smartphone--Secure"></i> HP Pasca</a>
                    <a href="#" onclick="loadMenuFinansial('/anggota/transaksiMultifinance')" ><i class="i-Car-3"></i> Multifinance</a>
                </div>
            </div>
        </div>
    </div>
</div>


