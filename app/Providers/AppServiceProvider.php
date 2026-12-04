<?php

namespace App\Providers;

use App\Contracts\GatewayPagamento;
use App\Gateways\JuntosSeFazGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(GatewayPagamento::class, fn () => new JuntosSeFazGateway(
            (string) config('services.juntos_se_faz.url'),
            (string) config('services.juntos_se_faz.token'),
            (int) config('services.juntos_se_faz.timeout', 10),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
