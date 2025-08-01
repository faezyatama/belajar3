<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Tenant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'kodePromosi',
        'upline',
        'password',
        'role',   // Tambahkan role
        'domain', // Untuk tenancy
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::created(function ($user) {
            //Menunggu pembayaran baru buat akun tenant nya
            // if (!empty($user->domain)) {
            //     $tenant = Tenant::create(['id' => $user->domain]);
            //     $tenant->domains()->create([
            //         'domain' => $user->domain . '.' . env('APP_CENTRAL_DOMAIN')
            //     ]);
            // }
        });
    }

    // Cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }


    public static function buatDataKopAwal(){
        DB::table('users_kops') 
        ->insert([
            'userId'=>Auth::id(),
            'skema'=>'Baru',
        ]);
    }
}
