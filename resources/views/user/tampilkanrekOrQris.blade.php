@if ($dataPenjualan->metodeBayar == 'qris')
@else
    <div class="text-center">
        <h4>Pembayaran</h4>
        <p>Silahkan Melakukan Pembayaran Ke Rekening Berikut</p>

        <img src="/img/bank/{{ $dataPenjualan->bank->images }}" width="50%" alt="">
        <h4>{{ $dataPenjualan->bank->namaBank }}</h4>
        <h6>NO REK. {{ $dataPenjualan->bank->norek }}</h6>
        <h6>AN. {{$dataPenjualan->bank->atasNama }}</h6>
        <hr style="margin: 1px; padding:1px;">
        Nominal Transfer:
        <h2>Rp. {{ number_format($dataPenjualan->penjualan_total, 0, '.', '.') }}</h2>
        <hr style="margin: 1px; padding:1px;">
        Lampirkan Bukti Transfer :
        <input type="file" class="form-control" accept=".jpg, .png">
    </div>
@endif
<br>
<div class="row">
    <div class="col-sm-3">
        <button onclick="batalkanTransfer()" class="btn btn-danger btn-block"><i class="fa fa-trash"></i></button>

    </div>
    <div class="col-sm-9">
        <button onclick="cekPembayaran()" class="btn btn-primary btn-block">Cek Pembayaran</button>

    </div>
</div>





