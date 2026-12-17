<?php

namespace HeroQR\Providers;

use HeroQR\Core\QRCodeGenerator;
use Illuminate\Support\ServiceProvider;

/**
 * Registers and bootstraps the QR code generation services for HeroQR package in Laravel.
 *
 * @deprecated This Laravel integration will be removed in the next major release
 * and published as a standalone package. The current integration remains supported
 * throughout the v2.1.x series.
 */
class HeroQRServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services
     *
     * @return void
     */
    public function boot()
    {
        // Load routes, config, or other resources here if needed
        // e.g. $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
    }

    /**
     * Register any application services
     *
     * @return void
     */
    public function register()
    {
        // Bind a fresh QRCodeGenerator instance per resolution to prevent state leakage
        $this->app->bind(QRCodeGenerator::class, function ($app) {
            return new QRCodeGenerator();
        });
    }
}
