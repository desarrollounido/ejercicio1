<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\LibroInterface;
use App\Repositories\Eloquent\LibroRepository;
use App\Repositories\Interfaces\AutorInterface;
use App\Repositories\Eloquent\AutorRepository;  

class ServiceProviderRepository extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(LibroInterface::class, LibroRepository::class);
        $this->app->bind(AutorInterface::class, AutorRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
