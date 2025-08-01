<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualans';
    protected $primaryKey = 'id';
    public $timestamps = true;



    protected $fillable = [
        'kode',
        'tanggal',
        'userId',
        'harga_total',
        'diskon_total',
        'penjualan_total',
        'metodeBayar',
        'buktiTransfer',
        'status'
    ];

    // Relasi ke penjualan_details (One-to-Many)
    public function details()
    {
        return $this->hasMany(PenjualanDetail::class, 'penjualanId', 'id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'metodeBayar', 'kode');
    }
}
