<div id="tab1-skemakopdes" class="card">
    <div class="card-body">
        <h4>Apakah Sudah Mendapatkan Notaris Untuk Pembuatan Akta koperasi ?</h4>
        <span>Apabila belum, silahkan mengisi form dibawah ini untuk pembuatan akta notaris secara online</span>
        <div class="container">
            <div class="mb-3">
                <label for="namaKuasa" class="form-label fw-bold">Nama Kuasa Penghadap Notaris</label>
                <input type="text" class="form-control" id="namaKuasa" placeholder="Nama Penerima Kuasa ...">
            </div>
            <div class="mb-3">
                <label for="emailKuasa" class="form-label fw-bold">Alamat Email
                </label>
                <input type="text" class="form-control" id="emailKuasa" placeholder="Email ...">
            </div>
            <div class="mb-3">
                <label for="hpKuasa" class="form-label fw-bold">Nomor HP</label>
                <input type="text" class="form-control" id="hpKuasa" placeholder="HP ...">
            </div>

            Bila Menggunakan Layanan Kami Silahkan Upload Kuasa Penghadap Notaris
            <div class="mb-4">
                <label class="form-label text-danger">Kuasa Penghadap Notaris (Max 5 MB)</label>
                <div class="upload-box" onclick="document.getElementById('upload3').click()">
                    <i class="fas fa-inbox"></i>
                    <p class="mt-2">Unggah atau tarik dokumen Kuasa Penghadap Notaris</p>
                    <input type="file" id="upload3" accept=".pdf,.doc,.docx" hidden>
                </div>
            </div>

        </div>
        <div class="col-md-12 text-right">

            <button onclick="submitNotaris()" class="btn btn-success btn-lg">
                Kirim & Selesai <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>

</div>



<script>
    function submitNotaris() {
        let file1 = $('#upload3')[0].files[0];

        var nama = $("#namaKuasa").val();
        var email = $("#emailKuasa").val();
        var hp = $("#hpKuasa").val();

        if (nama == '') {
            $.notify('Masukan Nama Penerima Kuasa', 'error');
            $("#namaKuasa").focus();
            return;
        }

        if (email == '') {
            $.notify('Masukan email Penerima Kuasa', 'error');
            $("#emailKuasa").focus();
            return;
        }
        if (hp == '') {
            $.notify('Masukan hp Penerima Kuasa', 'error');
            $("#hpKuasa").focus();
            return;
        }

        if (!file1) {
            $.notify('Dokumen Kuasa Penghadap Notaris belum dipilih', 'error');
            $('#upload3').focus();
            return;
        }


        if (file1.size > 5 * 1024 * 1024) {
            $.notify('Ukuran dokumen Musyawarah terlalu besar (maks. 5MB)', 'error');
            return;
        }


        let formData = new FormData();
        formData.append('upload1', file1);
        formData.append('nama', nama);
        formData.append('email', email);
        formData.append('hp', hp);
 
        $.ajax({
            url: '/user/submitNotaris', // Sesuaikan dengan route di web.php
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status == 'success') {
                    $.notify('Kuasa Penghadap Notaris berhasil di setting', 'success')
                    console.log("Berhasil dikirim:", response);
                    location.reload();
                } else {
                    $.notify('Periksa kembali pengisian form', 'error')
                }
                goToTop();
                setStep(4);
            },
            error: function(xhr) {
                $.notify('Upload gagal, periksa file atau jaringan.', 'error');
                console.log(xhr.responseText);
            }
        });
    }

    $(document).ready(function() {
        $('#upload3').on('change', function() {
            const fileName = this.files[0]?.name || '';
            if (fileName) {
                $('#labelUpload1').html(
                    `<i class="fas fa-check-circle text-success me-2"></i> File terpilih: <strong>${fileName}</strong>`
                );
            }
        });
    });
</script>
