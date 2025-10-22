<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Contracts\TruckRepositoryInterface::class,
            \App\Repositories\TruckRepository::class
        );
        $this->app->bind(
            \App\Contracts\HistoryRepositoryInterface::class,
            \App\Repositories\HistoryRepository::class
        );
        $this->app->bind(
            \App\Contracts\UserRepositoryInterface::class,
            \App\Repositories\UserRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
