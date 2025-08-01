<div id="tab1-skemakopdes" class="card">
    <div class="card-body">
        <h4>Pilih Jenis Usaha yang akan dijalankan Koperasi kamu</h4>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <label class="sectionusaha" onclick="selectOptionUsaha(this)">
                        <input type="checkbox" name="unit_usaha[]" value="unitSipi">

                        <div>
                            <div class="sectionusaha-title">Simpan Pinjam</div>
                            <div>Melayani usaha simpan pinjam kepada anggota koperasi</div>
                        </div>
                    </label>
                    <label class="sectionusaha" onclick="selectOptionUsaha(this)">
                        <input type="checkbox" name="unit_usaha[]" value="unitToko">

                        <div>
                            <div class="sectionusaha-title">Toko / Minimarket / Penjualan Retail</div>
                            <div>Melayani usaha penjualan di toko/minimarket</div>
                        </div>
                    </label>
                    <label class="sectionusaha" onclick="selectOptionUsaha(this)">
                        <input type="checkbox" name="unit_usaha[]" value="unitApotek">

                        <div>
                            <div class="sectionusaha-title">Apotek</div>
                            <div>Melayani usaha penjualan di Apotek / Obat-obatan</div>
                        </div>
                    </label>
                </div>
                <div class="col-md-6">
                    <label class="sectionusaha" onclick="selectOptionUsaha(this)">
                        <input type="checkbox" name="unit_usaha[]" value="unitGudang">

                        <div>
                            <div class="sectionusaha-title">Cold Storage / Gudang</div>
                            <div>Melayani Cold Storage / Ruang Penyimpanan Hasih pertanian / Gudang</div>
                        </div>
                    </label>
                    <label class="sectionusaha" onclick="selectOptionUsaha(this)">
                        <input type="checkbox" name="unit_usaha[]" value="unitKlinik">

                        <div>
                            <div class="sectionusaha-title">Klinik</div>
                            <div>Melayani Unit Usaha Klinik / Layanan Kesehatan Desa</div>
                        </div>
                    </label>
                    <label class="sectionusaha" onclick="selectOptionUsaha(this)">
                        <input type="checkbox" name="unit_usaha[]" value="unitTransportasi">

                        <div>
                            <div class="sectionusaha-title">Transportasi / Distribusi</div>
                            <div>Melayani usaha transportasi dan Distribusi</div>
                        </div>
                    </label>
                </div>
            </div>
            <h4>Apakah ada Jenis Usaha lainnya ?</h4>
            <strong> Unit Usaha Lain yang Dikelola Koperasi</strong>
            <input type="text" class="form-control" id="unitLain">
        </div>
        <div class="col-md-12 text-right">

            <button onclick="submitJenisUsahass()" class="btn btn-success btn-lg">
                Lanjutkan <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>


<script>
    function submitJenisUsahass() {
        let usahaDipilih = [];

        $('input[name="unit_usaha[]"]:checked').each(function() {
            usahaDipilih.push($(this).val());
        });

        if (usahaDipilih.length === 0) {
            $.notify("Pilih minimal satu unit usaha ya !", "error");
            return;
        }

        let formData = new FormData();
        usahaDipilih.forEach(function(item) {
            formData.append("unit_usaha[]", item);
        });

        formData.append("unitLainnya", $("#unitLain").val());
        formData.append("_token", $('meta[name="csrf-token"]').attr('content'));

        $.ajax({
            url: '/user/submitJenisUsaha', // Ganti sesuai endpoint Laravel kamu
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {

                $.notify('Jenis Usaha Koperasi berhasil di setting', 'success')
                // console.log("Berhasil dikirim:", response);
                // document.getElementById('divjenisusaha').style = 'display:none;'
                // document.getElementById('divnotaris').style = 'display:block;'
                goToTop();
                loadMenu('/user/profile')

            },
            error: function(xhr, status, error) {
                console.error("Gagal kirim:", error);
            }
        });
    }
</script>
