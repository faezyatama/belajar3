     @php
         $total = 0;
     @endphp
     <table class="table table-sm table-hover table-striped">
         @foreach ($software as $a)
             @php
                 $total = $total + $a->total;
             @endphp
             <tr>
                 <td>
                     <img src="/img/box/{{ $a->images }}" width="48px" alt="">
                 </td>
                 <td>
                     {{ $a->namaProduk }}
                 </td>
                 <td>
                     {{ $a->jumlah }} {{ $a->satuan }}
                 </td>
                 <td>
                     {{ number_format($a->total, 0, '.', '.') }}
                 </td>
                 <td>
                     <a href="#" onclick="hapusKeranjang('{{ $a->id }}')"><i class="fa fa-trash"></i></a>
                 </td>
             </tr>
         @endforeach
         @foreach ($pelatihan as $a)
             @php
                 $total = $total + $a->total;
             @endphp
             <tr>
                 <td>
                     <img src="/img/box/{{ $a->images }}" width="48px" alt="">
                 </td>
                 <td>
                     {{ $a->namaProduk }}
                 </td>
                 <td>
                     {{ $a->jumlah }} {{ $a->satuan }}
                 </td>
                 <td>
                     {{ number_format($a->total, 0, '.', '.') }}
                 </td>
                 <td>
                     <a href="#" onclick="hapusKeranjang('{{ $a->id }}')"><i class="fa fa-trash"></i></a>
                 </td>
             </tr>
         @endforeach
     </table>
     <table width=100%>
         <tr>
             <td>Total Pembayaran : </td>
             <td class="text-right">
                 <h4 id="totalsPembayaran">{{ number_format($total, 0, '.', '.') }}</h4>
             </td>
         </tr>
     </table>
     <button onclick="kirimRequestBayar()" class="btn btn-primary btn-block">Proses Pembayaran</button>
