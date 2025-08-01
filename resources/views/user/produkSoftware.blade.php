<style>
    .card img {
        object-fit: cover;
        transition: transform 0.3s ease-in-out;
        /* Efek transisi */
    }

    .card img:hover {
        transform: scale(1.1);
        /* Membesarkan gambar 20% saat hover */
    }
</style>
<div class="row justify-content-center">
    <div class="col-md-12 text-center">
        <h2>Produk Software Kami</h2>
        <p>Kamu juga dapat berlangganan software terpisah (tanpa paket). Dapatkan kemudahan pengelolaan koperasi dan semua unit usaha koperasi melalui sistem terintegasi.</p>
    </div>
</div>
<div class="container mt-4">
    <div class="row">
        @foreach ($produk as $a)
            <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4"> <!-- 5 produk per baris di layar besar -->
                <div class="card h-100 shadow-sm" style="background-color: rgb(233, 233, 233)">
                    <img src="/img/box/{{ $a->images }}" class="card-img-top" alt="">
                    <div class=" text-center" style="margin: 5px">
                        <h6 class="card-title">{{ $a->namaProduk }}</h6>
                        <strong class="fw-bold text-danger">Rp.
                            {{ number_format($a->hargaUmum, 0, '.', '.') }}</strong><br>
                        <a onclick="tambahkanKeKeranjang('{{ $a->id }}')" href="#"
                            class="btn btn-sm btn-primary">Tambahkan
                            !</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

 