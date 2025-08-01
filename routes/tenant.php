<?php

declare(strict_types=1);

use App\Http\Controllers\Tenant\TenantController;
use App\Models\Tenant\Param;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {

    Route::get('/', [TenantController::class, 'index'])->name('admin.dashboard');

    // Route::get('/', function () {
 
    //     $appname = Param::find('APP_NAME');
    //     return 'This is your multi-tenant application. The id of the current tenant is ' . $appname;
    // });

});
