

<div id="tab1-skemakopdes" class="card">
    <div class="card-body">
        <h4>Apakah koperasi kamu sudah memiliki Berita Acara Pembentukan ?</h4>
        <p>Apabila kamu belum melakukan Musyawarah desa, berikut ini kamu bisa download contoh hasil musyawarah desa dan
            berita acara rapat anggota. setelah di lengkapi kamu bisa upload pada form dibawah ini.
            <br>
            <a href="/download"><i class="fa fa-download"></i> Download Contoh Berita acara musyawarah desa khusus</a><br>
            <a href="/download"><i class="fa fa-download"></i> Download Contoh Berita acara rapat anggota</a>
        </p>
        <div class="container">
            <div class="container mt-5">
                <div class="mb-4">
                    <label class="form-label text-danger">* Berita Acara Musyawarah Desa Khusus (Max 25 MB)</label>
                    <div class="upload-box" onclick="document.getElementById('upload1').click()">
                        <i class="fas fa-inbox"></i>
                        <p class="mt-2" id="labelUpload1">Unggah atau tarik dokumen Berita Acara Musyawarah Desa
                            Khusus ke sini</p>
                        <input type="file" id="upload1" accept=".pdf,.doc,.docx" hidden>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-danger">* Berita Acara Rapat Anggota (Max 25 MB)</label>
                    <div class="upload-box" onclick="document.getElementById('upload2').click()">
                        <i class="fas fa-inbox"></i>
                        <p class="mt-2" id="labelUpload2">Unggah atau tarik dokumen Berita Acara Rapat Anggota ke sini
                        </p>
                        <input type="file" id="upload2" accept=".pdf,.doc,.docx" hidden>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-md-12 text-right">

            <button onclick="beritaAcaraSubmit()" class="btn btn-success btn-lg">
                Lanjutkan <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>

</div>

<script>
    function beritaAcaraSubmit() {
        let file1 = $('#upload1')[0].files[0];
        let file2 = $('#upload2')[0].files[0];

        if (!file1) {
            $.notify('Dokumen Berita Acara Musyawarah Desa Khusus belum dipilih', 'error');
            $('#upload1').focus();
            return;
        }

        if (!file2) {
            $.notify('Dokumen Berita Acara Rapat Anggota belum dipilih', 'error');
            $('#upload2').focus();
            return;
        }

        if (file1.size > 25 * 1024 * 1024) {
            $.notify('Ukuran dokumen Musyawarah terlalu besar (maks. 25MB)', 'error');
            return;
        }
        if (file2.size > 25 * 1024 * 1024) {
            $.notify('Ukuran dokumen Rapat Anggota terlalu besar (maks. 25MB)', 'error');
            return;
        }

        let formData = new FormData();
        formData.append('upload1', file1);
        formData.append('upload2', file2);

        $.ajax({
            url: '/user/submitberitaacara', // Sesuaikan dengan route di web.php
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status == 'success') {
                    $.notify('Berita Acara Koperasi berhasil di setting', 'success')
                    console.log("Berhasil dikirim:", response);
                    document.getElementById('divba').style = 'display:none;'
                    document.getElementById('divjenisusaha').style = 'display:block;'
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
        $('#upload1').on('change', function() {
            const fileName = this.files[0]?.name || '';
            if (fileName) {
                $('#labelUpload1').html(
                    `<i class="fas fa-check-circle text-success me-2"></i> File terpilih: <strong>${fileName}</strong>`
                    );
            }
        });

        $('#upload2').on('change', function() {
            const fileName = this.files[0]?.name || '';
            if (fileName) {
                $('#labelUpload2').html(
                    `<i class="fas fa-check-circle text-success me-2"></i> File terpilih: <strong>${fileName}</strong>`
                    );
            }
        });
    });
</script>
