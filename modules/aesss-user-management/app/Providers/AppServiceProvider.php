<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // AESSS uses Malaysia time for all dates (change it in config/aesss.php).
        $tz = config('aesss.timezone', 'Asia/Kuala_Lumpur');
        config(['app.timezone' => $tz]);
        date_default_timezone_set($tz);
    }
}
