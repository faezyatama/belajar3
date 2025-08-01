 <!-- Footer Start -->
 <div class="flex-grow-1"></div>
 <div class="app-footer">
     <div class="row">
         <div class="col-md-8">
             @php
                 $pengumuman = Session::get('pengumuman');
                 try {
                     $peng = '/img/info/' . $pengumuman->img;
                 } catch (Exception $e) {
                     $peng = '/img/logo.png';
                 }
             @endphp

             @if ($peng = '/img/logo.png')
                 <div class="row">
                     
                     <div class="col-md-10">
                         <strong>Dapatkan informasi terbaru seputar {{ env('APP_NAME', 'Koperasi') }} </strong><br>
                     </div>
                 </div>
             @else
                 <div class="row">

                     <div class="col-md-10">
                         <strong>Dapatkan informasi terbaru seputar {{ env('APP_NAME', 'Koperasi') }} </strong><br>
                         <span><strong>{{ $pengumuman->topik }}</strong></span> |
                         <span><strong>{{ $pengumuman->message }}</strong></span> <br>
                         <span> {{ $pengumuman->sub1 }} </span> <br>
                         <span> {{ $pengumuman->sub2 }} </span>
                     </div>
                 </div>
             @endif
         </div>
         <div class="col-md-4 align-items-right text-right">
             <div class="row  text-right">
                 <img width="120px" class="logo" src="/img/logo.png" alt="">
                 <div style="margin-top: 15px">
                     <small class="m-0">&copy; {{ date('Y') }} {{ env('APP_NAME', 'Koperasi') }}</small>
                 </div>
             </div>
         </div>
     </div>

 </div>
 <!-- fotter end -->
