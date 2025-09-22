<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Route::group([
            'prefix' => 'api/v1/auth',
            'middleware' => 'api'
        ], function (){
            require base_path('routes/authRoute.php');
        });
        Route::group([
            'prefix' => 'api/v1/product',
            'middleware' => 'auth'
        ], function (){
            require base_path('routes/productRoute.php');
        });
        Route::group([
            'prefix' => 'api/v1/order',
            'middleware' => 'auth'
        ], function (){
            require base_path('routes/orderRoute.php');
        });

    }
}
