<h4>Daftarkan Koperasi</h4>
<span>Nama Koperasi</span>
<input type="text" id="namaKoperasi" class="form-control">

<span>Nama Domain / Nama Desa</span>
<input type="text" id="domainKoperasi" class="form-control">

<span>Alamat</span>
<input type="text" id="alamatKoperasi" class="form-control">
<span>Telepon / HP</span>
<input type="text" id="hpKoperasi" class="form-control">

<div class="form-group">
    Provinsi
    <select required name="provinsiNow" onchange="provinsiTerpilih2(this);" id="provinsiNow" class="form-control">
        <option  value="">Pilih Provinsi ...</option>

        @foreach ($provinsiData as $a)
            <option value="{{ $a->namaprovinsi }}">{{ $a->namaprovinsi }}</option>
        @endforeach
    </select>
</div>
<div class="form-group">
    Kabupaten
    <select required name="kabupatenNow" onchange="kabupatenTerpilih2(this);" id="kabupatenNow" class="form-control">
        <option id="ddkabupaten2" value=""></option>
    </select>
</div>
<div class="form-group">
    Kecamatan
    <select required name="kecamatanNow" id="kecamatanNow" class="form-control">
        <option id="ddkecamatan2" value=""></option>
    </select>
</div>



<button onclick="daftarkanKoperasiDanBayar()" class="btn btn-primary btn-block">Proses Pembayaran S</button>


<script>


    function provinsiTerpilih2(provinsi) {
        var prov = provinsi.value;
        $.ajax({
            type: 'GET',
            url: "provinsiTerpilih",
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
