<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Contracts\SertifikatRepositoryInterface;
use App\Repositories\EloquentSertifikatRepository;
use App\Services\CertificateVerifier;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        // Repository Pattern
        $this->app->bind(
            SertifikatRepositoryInterface::class,
            EloquentSertifikatRepository::class
        );

        // Singleton Pattern
        $this->app->singleton(
            CertificateVerifier::class
        );
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        //
    }
}
