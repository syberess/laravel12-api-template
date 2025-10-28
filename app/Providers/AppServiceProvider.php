<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Response;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */


    public function boot(): void
    {
        Response::macro('success', function ($data = null, string $message = 'OK', int $code = 200) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data'    => $data,
            ], $code);
        });

        Response::macro('error', function (string $message, int $code = 400, $errors = null) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'errors'  => $errors,
            ], $code);
        });
    }

}
