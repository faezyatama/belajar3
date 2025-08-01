<h4>Pilih metode Pembayaran</h4>
<p>silahkan pilih beberapa metode pembayaran dibawah ini</p>

<table width="100%" class="table table-striped table-sm">
    @foreach($bank as $a)
    <tr>
        <td><input type="radio" name="metode_pembayaran" value="{{$a->kode}}"></td>
        <td><img src="/img/bank/{{$a->images}}" width="60px" alt=""></td>
        <td>{{$a->namaBank}}</td>
    </tr>
    @endforeach
     
</table>
<hr>
<p style="display: none;">Metode Terpilih: <span id="metodeTerpilih">Belum dipilih</span></p>


<button onclick="tampilkanRekeningPembayaran()" class="btn btn-primary btn-block">Proses Pembayaran</button>


<script>
    document.querySelectorAll('input[name="metode_pembayaran"]').forEach((radio) => {
        radio.addEventListener("change", function() {
            document.getElementById("metodeTerpilih").innerText = this.value;
        });
    });

    function tampilkanRekeningPembayaran(){
        var pilihan = $("#metodeTerpilih").html();
        if(pilihan == "Belum dipilih"){
            $.notify('Pilih Metode Pembayaran','error')
            return;

        }

        var token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: '/user/tampilkanRekeningPembayaran',
                type: 'POST',
                data: {
                    pilihan:pilihan,
                    _token: token,
                },
                error: function(res) {
                    console.log(res);
                },
                success: function(res) {
                    $('#content-cekout').html(res.data)
                }
            });

     }
</script>
