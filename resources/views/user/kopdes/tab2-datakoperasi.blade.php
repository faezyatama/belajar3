<div id="tab1-skemakopdes" class="card">
    <div class="card-body">
        <h4>Lengkapi Nama Koperasi dan Domisili</h4>
        <div class="container">
            <div class="mb-3">
                <label for="namaKoperasi" class="form-label fw-bold">Nama Koperasi</label>
                <input type="text" class="form-control" id="namaKoperasi"
                    placeholder="Contoh : Koperasi Merah Putih Sukorejo..... ">
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label fw-bold">Alamat</label>
                <input type="text" class="form-control" id="alamat">
            </div>
            <div class="form-group">
                <label for="provinsiNow" class="form-label fw-bold">Provinsi</label>
                <select required name="provinsiNow" onchange="provinsiTerpilih2(this);" id="provinsiNow"
                    class="form-control">
                    <option value="">Pilih Provinsi ...</option>

                    @foreach ($provinsiData as $a)
                        <option value="{{ $a->namaprovinsi }}">{{ $a->namaprovinsi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="kabupatenNow" class="form-label fw-bold">Kabupaten / Kota</label>
                <select required name="kabupatenNow" onchange="kabupatenTerpilih2(this);" id="kabupatenNow"
                    class="form-control">
                    <option id="ddkabupaten2" value=""></option>
                </select>
            </div>
            <div class="form-group">
                <label for="kecamatanNow" class="form-label fw-bold">Kecamatan</label>
                <select required name="kecamatanNow" id="kecamatanNow" class="form-control">
                    <option id="ddkecamatan2" value=""></option>
                </select>
            </div>


            <div class="mb-3">
                <label for="kelurahan" class="form-label fw-bold">Desa / Kelurahan</label>
                <input type="text" class="form-control" id="kelurahan">
            </div>

        </div>
        <div class="col-md-12 text-right">
            <button onclick="getDataKopSubmit()" class="btn btn-success btn-lg">
                Lanjutkan <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>

</div>

<script>
    function provinsiTerpilih2(provinsi) {
        var prov = provinsi.value;
        $.ajax({
            type: 'GET',
            url: "/user/provinsiTerpilih",
            data: {
                provinsi: prov,
            },

            success: function(data) {
                var newSel = data.kabupaten;
                var oldSel = $('#kabupatenNow').get(0);
                while (oldSel.options.length > 0) {
                    oldSel.remove(oldSel.options.length - 1);
                }
                for (i = 0; i < newSel.length; i++) {
                    var opt = document.createElement('option');
                    opt.text = newSel[i];
                    opt.value = newSel[i];
                    oldSel.add(opt, null);
                }

                var oldSels = $('#kecamatanNow').get(0);
                while (oldSels.options.length > 0) {
                    oldSels.remove(oldSels.options.length - 1);
                }
            }
        });
    }

    function kabupatenTerpilih2(kabupaten) {
        var prov = document.getElementById('provinsiNow').value;
        var kab = kabupaten.value;

        $.ajax({
            type: 'GET',
            url: "kabupatenTerpilih",
            data: {
                provinsi: prov,
                kabupaten: kab,
            },
            success: function(data) {

                var newSel = data.kecamatan;
                var oldSel = $('#kecamatanNow').get(0);
                while (oldSel.options.length > 0) {
                    oldSel.remove(oldSel.options.length - 1);
                }
                for (i = 0; i < newSel.length; i++) {
                    var opt = document.createElement('option');
                    opt.text = newSel[i];
                    opt.value = newSel[i];
                    oldSel.add(opt, null);
                }
            }
        });
    }
</script>
<script>
    function getDataKopSubmit() {
        var nama = $("#namaKoperasi").val();
        var alamat = $("#alamat").val();
        var provinsi = $("#provinsiNow").val();
        var kabupaten = $("#kabupatenNow").val();
        var kecamatan = $("#kecamatanNow").val();
        var kelurahan = $("#kelurahan").val();
        if (nama == '') {
            $.notify('Nama Koperasi belum disi', 'error');
            $("#namaKoperasi").focus();
            return;
        }
        if (alamat === '') {
            $.notify('Alamat belum diisi', 'error');
            $("#alamat").focus();
            return false;
        }

        if (provinsi === '') {
            $.notify('Provinsi belum dipilih', 'error');
            $("#provinsiNow").focus();
            return false;
        }

        if (kabupaten === '') {
            $.notify('Kabupaten belum dipilih', 'error');
            $("#kabupatenNow").focus();
            return false;
        }

        if (kecamatan === '') {
            $.notify('Kecamatan belum dipilih', 'error');
            $("#kecamatanNow").focus();
            return false;
        }

        if (kelurahan === '') {
            $.notify('Kelurahan belum dipilih', 'error');
            $("#kelurahan").focus();
            return false;
        }

        $.ajax({
            url: '/user/submitkopdata', // Ganti sesuai endpoint Laravel kamu
            method: 'POST',
            data: {
                nama: nama,
                alamat: alamat,
                provinsi: provinsi,
                kabupaten: kabupaten,
                kecamatan: kecamatan,
                kelurahan: kelurahan,
                _token: '{{ csrf_token() }}' // Penting untuk Laravel!
            },
            success: function(response) {
                if (response.status == 'success') {
                    $.notify('Data Koperasi berhasil di setting', 'success')
                    console.log("Berhasil dikirim:", response);
                    document.getElementById('divkop').style = 'display:none;'
                    document.getElementById('divjenisusaha').style = 'display:block;'
                } else {
                    $.notify('Periksa kembali pengisian form', 'error')
                }
                goToTop();
            },
            error: function(xhr, status, error) {
                console.error("Gagal kirim:", error);
            }
        });
    }
</script>
