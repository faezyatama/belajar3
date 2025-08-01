<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-2 text-center">
                <img src="/img/logo/logokoperasi.png" alt="" width="90%" >
            </div>
            <div class="col-md-10">
                <table class="table table-striped">
                    <tr>
                        <td>Nama Koperasi</td>
                        <td><strong>{{ $data->nama }}</strong></td>
                    </tr>
                    <tr>
                        <td>Alamat Kantor Koperasi</td>
                        <td><strong>{{ $data->alamat }} - {{ $data->kelurahan }} <br> {{ $data->kecamatan }} -
                                {{ $data->kabupaten }} <br> {{ $data->provinsi }} </strong>
                        </td>
                    </tr>
                    <tr>
                        <td>Unit Usaha Simpan Pinjam</td>
                        @if ($data->unitSipi == 1)
                            <td> <i class="fa fa-check-circle text-success"></i> <strong> Simpan Pinjam</strong></td>
                        @else
                            <td> <i class="fa fa-times text-danger"></i> <strong> Tidak Ada Layanan Simpan
                                    Pinjam</strong></td>
                        @endif
                    </tr>
                    <tr>
                        <td>Unit Usaha Toko / Minimarket</td>
                        @if ($data->unitToko == 1)
                            <td> <i class="fa fa-check-circle text-success"></i> <strong> Toko / Minimarket</strong></td>
                        @else
                            <td> <i class="fa fa-times text-danger"></i> <strong> Tidak Ada Unit Toko /
                                    Minimarket</strong></td>
                        @endif
                    </tr>
                    <tr>
                        <td>Unit Usaha Gudang / Cold Storage</td>
                        @if ($data->unitGudang == 1)
                            <td> <i class="fa fa-check-circle text-success"></i> <strong> Unit Gudang / Cold
                                    Storage</strong></td>
                        @else
                            <td> <i class="fa fa-times text-danger"></i> <strong> Tidak Ada Unit Gudang / Cold
                                    Storage</strong></td>
                        @endif
                    </tr>
                    <tr>
                        <td>Unit Usaha Distribusi dan Transportasi</td>
                        @if ($data->unitTransportasi == 1)
                            <td> <i class="fa fa-check-circle text-success"></i> <strong> Unit
                                    Distribusi/Transportasi</strong></td>
                        @else
                            <td> <i class="fa fa-times text-danger"></i> <strong> Tidak Ada Unit Distribusi /
                                    Transportasi</strong></td>
                        @endif
                    </tr>
                    <tr>
                        <td>Unit Usaha Apotek</td>
                        @if ($data->unitApotek == 1)
                            <td> <i class="fa fa-check-circle text-success"></i> <strong> Unit Apotek</strong></td>
                        @else
                            <td> <i class="fa fa-times text-danger"></i> <strong> Tidak Ada Unit Apotek</strong></td>
                        @endif
                    </tr>
                    <tr>
                        <td>Unit Usaha Klinik</td>
                        @if ($data->unitApotek == 1)
                            <td> <i class="fa fa-check-circle text-success"></i> <strong> Unit Klinik Kesehatan</strong>
                            </td>
                        @else
                            <td> <i class="fa fa-times text-danger"></i> <strong> Tidak Ada Unit Klinik
                                    Kesehatan</strong></td>
                        @endif
                    </tr>
                    <tr>
                        <td>Unit Usaha Lainnya</td>
                        @if ($data->unitLainnya != '')
                            <td> <i class="fa fa-check-circle text-success"></i> <strong>
                                    {{ $data->unitLainnya }}</strong></td>
                        @else
                            <td> <strong> Tidak Ada Unit lainnya</strong></td>
                        @endif
                    </tr>
                </table>
            </div>
        </div>

    </div>
</div>
