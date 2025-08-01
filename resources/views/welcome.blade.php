@extends('layouts.appMasterSaas')

@section('title', __('Welcome'))

@section('content')
    <div class="container" id="content">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center">
                <img src='/img/welcome.jpg' width="60%"><br><br>
                <h2>Selamat Datang di Dashboard Kopdes Merah Putih</h2>
                <strong><span>{{env('APP_NAME')}}</span></strong>
                <p>Aplikasi untuk memudahkan kamu mendapatkan segala informasi terbaru.</p>
                <a href="/user/"  class="btn btn-success btn-lg"> <i class="fa fa-paper-plane"></i> &nbsp; Ke Dashboard Saya</a>
            </div>
        </div>
    </div>
@endsection
