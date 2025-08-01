<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    use HasFactory;

    protected $table = 'penjualan_details';
    protected $primaryKey = 'id';
    public $timestamps = true;

   


    protected $fillable = [
        'penjualanId', // Foreign Key ke penjualans
        'tanggal',
        'produkId',
        'quantity',
        'harga',
        'diskon',
        'total',
    ];

    // Relasi ke penjualans (Many-to-One)
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'penjualanId', 'id');
    }
}
