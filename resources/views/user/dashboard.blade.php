@extends('layouts.appUser')

@section('title', __('Dashboard'))

@section('content')
    <div class="container" id="content">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center">
                <img src='/img/welcome.jpg' width="60%"><br><br>
                <h2>Selamat Datang di Dashboard Kopdes Merah Putih</h2>
                <strong><span>{{env('APP_NAME')}}</span></strong>
                <p>Aplikasi untuk memudahkan kamu mendapatkan segala informasi terbaru.</p>
            </div>
        </div>
    </div>
@endsection
