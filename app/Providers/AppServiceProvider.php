<?php

namespace App\Providers;

use App\Services\FlightDataService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // tell the container how to build the service, using the url and key from config
        $this->app->singleton(FlightDataService::class, function () {
            return new FlightDataService(
                config('services.flight_data.url'),
                config('services.flight_data.key'),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
