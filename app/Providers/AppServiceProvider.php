<?php

namespace App\Providers;

use App\Domain\Queue\Batch\BatchRepository as RevoicBatchRepository;
use Illuminate\Bus\BatchFactory;
use Illuminate\Bus\BatchRepository;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->extend(BatchRepository::class, function () {
            return new RevoicBatchRepository(resolve(BatchFactory::class), resolve(Connection::class), 'job_batches');
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Production runs behind a TLS-terminating proxy; local Sail/demo setups use plain http.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Vite::macro('img', fn ($asset) => $this->asset("resources/img/{$asset}"));

        $this->app->bind(RevoicBatchRepository::class, function () {
            return new RevoicBatchRepository(resolve(BatchFactory::class), resolve(Connection::class), 'job_batches');
        });
    }
}
