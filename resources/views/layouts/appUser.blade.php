<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>KOPDES MERAH PUTIH | @yield('title')</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    <script src="https://kit.fontawesome.com/80aec85ec4.js" crossorigin="anonymous"></script>

    <link id="gull-theme" rel="stylesheet" href="/css/userSaas/lite-purple.min.css">
    <link rel="stylesheet" href="/css/userSaas/perfect-scrollbar.css">
    <link rel="stylesheet" href="/css/userSaas/sidebarcss.css">
    <link rel="stylesheet" href="/css/userSaas/toastr.css">
    <link rel="stylesheet" href="/css/userSaas/pin.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <style>
        .main-content-wrap {
            height: 90vh;
            overflow-y: auto;
            scroll-behavior: smooth;
        }
        #preloader {
        position: fixed;
        z-index: 9999;
        background: rgba(255, 255, 255, 0.95);
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .loader {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .spinner {
        animation: rotate 2s linear infinite;
        width: 80px;
        height: 80px;
    }

    .path {
        stroke: #3498db;
        stroke-linecap: round;
        animation: dash 1.5s ease-in-out infinite;
    }

    @keyframes rotate {
        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes dash {
        0% {
            stroke-dasharray: 1, 150;
            stroke-dashoffset: 0;
        }
        50% {
            stroke-dasharray: 90, 150;
            stroke-dashoffset: -35;
        }
        100% {
            stroke-dasharray: 90, 150;
            stroke-dashoffset: -124;
        }
    }
    </style>
</head>

<body class="text-left">

    <div class="app-admin-wrap layout-sidebar-large clearfix">
        @include('user.includes.partials.header')
        @include('user.includes.partials.sidebarMenu')

        <div class="main-content-wrap sidenav-open d-flex flex-column">
            <div id="preloader">
                <div class="loader">
                    <svg class="spinner" viewBox="0 0 50 50">
                        <circle class="path" cx="25" cy="25" r="20" fill="none" stroke-width="5"></circle>
                    </svg>
                    <p style="margin-top: 20px; font-size: 16px; color: #555;">Loading yaa~</p>
                </div>
            </div>
            <div class="main-content">

                @yield('content')


            </div>

            @include('user.includes.partials.footer')

        </div>
    </div>
    {{-- @include('frontend.includes.partials.search') --}}
    @include('user.includes.partials.menuKanan')


    <script src="/js/userSaas/common-bundle-script.js"></script>
    <script src="/js/userSaas/echarts.min.js"></script>
    <script src="/js/userSaas/echart.options.min.js"></script>
    <script src="/js/userSaas/dashboard.v1.script.js"></script>
    <script src="/js/userSaas/script.js"></script>
    <script src="/js/userSaas/sidebar.large.script.js"></script>
    <script src="/js/userSaas/customizer.script.js"></script>
    <script src="/js/userSaas/sidebar.js"></script>
    <script src="/js/userSaas/dashboardAnggota.js"></script>
    <script src="/js/userSaas/toastr.min.js"></script>
    <script src="/js/userSaas/toastr.script.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.13.4/jquery.mask.min.js"></script>
    <script>
        $('.money').mask('00.000.000.000', {
            reverse: true
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>




    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })
    </script>

    <script>
        updateBadge(0)

        function updateBadge(value) {
            var badge = document.getElementById("jumlahKeranjang");
            if (value > 0) {
                badge.textContent = value;
                badge.style.display = "inline-block";
            } else {
                badge.style.display = "none";
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            loadKeranjang()
        });

        function loadKeranjang() {
            var token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: '/user/loadKeranjang',
                type: 'POST',
                data: {
                    _token: token,
                },
                error: function(res) {
                    console.log(res);
                },
                success: function(res) {
                    $('#content-cekout').html(res.data)
                    updateBadge(res.total)
                }
            });
        }

        function tambahkanKeKeranjang(id) {
            var token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: '/user/tambahKeKeranjang',
                type: 'POST',
                data: {
                    id: id,
                    _token: token,
                },
                error: function(res) {
                    console.log(res);
                },
                success: function(res) {
                    $('#content-cekout').html(res.data)
                    updateBadge(res.total)
                    $.notify('Telah ditambahkan ke keranjang', 'success')
                }
            });
        }

        function hapusKeranjang(id) {
            var token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: '/user/hapusKeranjang',
                type: 'POST',
                data: {
                    id: id,
                    _token: token,
                },
                error: function(res) {
                    console.log(res);
                },
                success: function(res) {
                    $('#content-cekout').html(res.data)
                    updateBadge(res.total)
                }
            });
        }

        function kirimRequestBayar() {

            var totalsPembayaran = $("#totalsPembayaran").html();
            if (totalsPembayaran == 0) {
                $.notify('Belum ada layanan yang akan diproses', 'error')
                return;
            }
            var token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: '/user/kirimRequestBayar',
                type: 'POST',
                data: {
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

        function daftarkanKoperasiDanBayar() {
            var namaKoperasi = $("#namaKoperasi").val();
            var domainKoperasi = $("#domainKoperasi").val();
            var alamatKoperasi = $("#alamatKoperasi").val();
            var hpKoperasi = $("#hpKoperasi").val();
            var provinsiNow = $("#provinsiNow").val();
            var kabupatenNow = $("#kabupatenNow").val();
            var kecamatanNow = $("#kecamatanNow").val();
            if (namaKoperasi == "") {
                $.notify('Silahkan Mengisi Nama Koperasi', 'error');
                return
            }
            if (domainKoperasi == "") {
                $.notify('Silahkan Mengisi Domain Koperasi', 'error');
                return
            }
            if (alamatKoperasi == "") {
                $.notify('Silahkan Mengisi Alamat Koperasi', 'error');
                return
            }
            if (hpKoperasi == "") {
                $.notify('Silahkan Mengisi Telepon / HP Koperasi', 'error');
                return
            }
            if ((provinsiNow == "") || (kabupatenNow == "") || (kecamatanNow == "")) {
                $.notify('Silahkan Mengisi Alamat Koperasi dengan lengkap', 'error');
                return
            }
            $.ajax({
                type: 'POST',
                url: "/user/daftarkanKoperasiDanBayar",
                data: {
                    namaKoperasi: namaKoperasi,
                    domainKoperasi: domainKoperasi,
                    alamatKoperasi: alamatKoperasi,
                    hpKoperasi: hpKoperasi,
                    provinsiNow: provinsiNow,
                    kabupatenNow: kabupatenNow,
                    kecamatanNow: kecamatanNow,
                    _token: '{{ csrf_token() }}'
                },
                error: function(res) {
                    console.log(res);
                },
                success: function(res) {
                    if (res.status == 'success') {
                        $('#content-cekout').html(res.data)
                    } else {
                        $.notify(res.message, 'error');

                    }

                }
            });
        }
    </script>
    <script>
        function cekPembayaran() {

            var token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: '/user/cekPembayaran',
                type: 'POST',
                data: {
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

        function batalkanTransfer() {
            var token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: '/user/batalkanTransfer',
                type: 'POST',
                data: {
                    _token: token,
                },
                error: function(res) {
                    console.log(res);
                },
                success: function(res) {
                    loadKeranjang();
                }
            });

        }
    </script>
    <script>
        function goToTop() {
            const scrollContainer = document.querySelector('.main-content-wrap');
            scrollContainer.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.display = 'none';
            }
        });
    </script>
</body>

</html>
