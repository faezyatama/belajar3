   <!-- ============ Search UI End ============= -->
   <!-- ============ Large Sidebar Layout End ============= -->
   <!-- ============ Customizer ============= -->
   <div class="customizer">
       <div id="cartToggle" class="handle" (click)="isOpen = !isOpen">
           <i class="fa fa-shopping-cart"></i>
           <span id="jumlahKeranjang"
               class="position-absolute top-10 start-100 translate-middle-y badge rounded-pill bg-danger"
               style="font-size: 8px; margin-top:5px; padding: 2px 3px; display: none;">
               0
           </span>
       </div>
       <div class="customizer-body" data-perfect-scrollbar data-suppress-scroll-x="true">
           <div class="accordion" id="accordionCustomizer">
               <div class="card">
                   <div class="card-header" id="headingOne">
                       <p class="mb-0">
                           Layanan Ini akan aktif setelah melakukan pembayaran. Bila terdapat kendala dapat menghubungi
                           kami.
                       </p>
                   </div>

                   <div class="card-body">
                       <div id="content-cekout">
                           <div class="text-center">
                               <img src="/img/nocart.jpg" width="70%" alt="">
                               <h6>Belum ada data di Keranjang</h6>
                           </div>

                       </div>
                   </div>
               </div>
               {{-- <div class="card">
                   <div class="card-header" id="headingTwo">
                       <p class="mb-0">
                           Dark Version
                       </p>
                   </div>
                   <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo"
                       data-parent="#accordionCustomizer">
                       <div class="card-body">
                           <label class="checkbox checkbox-primary">
                               <input type="checkbox" id="dark-checkbox">
                               <span>Enable Dark Mode</span>
                               <span class="checkmark"></span>
                           </label>
                       </div>
                   </div>
               </div> --}}
           </div>
       </div>
   </div>

  