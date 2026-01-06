<?php
namespace MajidGaravand\NovinoPay;

use Illuminate\Support\ServiceProvider;

class NovinoPayServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/novinopay.php',
            'novinopay'
        );
    }

    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../config/novinopay.php' => config_path('novinopay.php'),
        ], 'novinopay-config');
    }
}
