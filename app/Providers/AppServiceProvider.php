<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Typesense\Client;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(Client::class, function () {
            return new Client([
                'api_key' => config('services.typesence.api_key'),
                'nodes' => [
                    [
                        'host' => config('services.typesence.host'),
                        'port' => config('services.typesence.port'),
                        'protocol' => config('services.typesence.protocol'),
                    ]
                ],
                'connection_timeout_seconds' => 3,
            ]);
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
