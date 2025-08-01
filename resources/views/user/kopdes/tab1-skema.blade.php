<div id="tab1-skemakopdes" class="card">
    <div class="card-body">
        <h4>Pilih salah satu dari tiga skema yang disediakan</h4>
        <div class="container">
            {{-- //['Baru', 'Pengembangan', 'Revitalisasi', 'Ready']) --}}
            <label class="section selected" onclick="selectOption(this)">
                <input type="radio" name="skema" value="Baru" checked>
                <div>
                    <div class="section-title">Membangun Koperasi Baru</div>
                    <div>Dibentuk melalui musyawarah desa dengan melibatkan calon anggota koperasi sebanyak-banyaknya
                        dari masyarakat desa untuk membentuk Koperasi Desa/Kelurahan Merah Putih. Jumlah anggota dapat
                        dikembangkan lebih banyak.</div>
                </div>
            </label>

            <label class="section" onclick="selectOption(this)">
                <input type="radio" name="skema" value="Pengembangan">
                <div>
                    <div class="section-title">Mengembangkan Yang Sudah Ada</div>
                    <div>Dibentuk melalui rapat Perubahan Anggaran Dasar melibatkan masyarakat desa untuk membentuk
                        Koperasi Desa/Kelurahan Merah Putih.</div>
                </div>
            </label>

            <label class="section " onclick="selectOption(this)">
                <input type="radio" name="skema" value="Revitalisasi">
                <div>
                    <div class="section-title">Revitalisasi Koperasi</div>
                    <div>Dibentuk melalui pembentukan tim Revitalisasi internal Koperasi, terdiri dari perangkat
                        organisasi (Pengurus, Pengawas, Anggota, dan Karyawan) dengan mempertimbangkan kualitas Sumber
                        Daya Manusia/kompetensi.</div>
                </div>
            </label>

            <label class="section" onclick="selectOption(this)">
                <input type="radio" name="skema" value="Ready">
                <div>
                    <div class="section-title">Koperasi Sudah Berdiri</div>
                    <div>Bila koperasi kamu sudah berdiri dan ingin melakukan digitalisasi pengelolaan koperasi dan unit
                        usaha menggunakan sistem/aplikasi dari Kopdesa. </div>
                </div>
            </label>
        </div>
        <div class="col-md-12 text-right">
            <button onclick="getSelectedSkemaAndSubmit()" class="btn btn-success btn-lg"> <i
                    class="fa fa-arrow-right"></i> Lanjutkan</button>
        </div>
    </div>
</div>

<script>
    function getSelectedSkemaAndSubmit() {
        const selectedSkema = document.querySelector('input[name="skema"]:checked').value;
        console.log("Skema dipilih:", selectedSkema);
        $.ajax({
            url: '/user/submitskema', // Ganti sesuai endpoint Laravel kamu
            method: 'POST',
            data: {
                skema: selectedSkema,
                _token: '{{ csrf_token() }}' // Penting untuk Laravel!
            },
            success: function(response) {
                if (response.status == 'success') {
                    $.notify('Skema Koperasi berhasil di setting', 'success')
                    console.log("Berhasil dikirim:", response);
                    document.getElementById('divskema').style = 'display:none;'
                    document.getElementById('divkop').style = 'display:block;'
                } else {
                    $.notify('Periksa kembali pengisian form', 'error')
                }
                goToTop();
                setStep(2);
            },
            error: function(xhr, status, error) {
                console.error("Gagal kirim:", error);
            }
        });
    }
</script>
