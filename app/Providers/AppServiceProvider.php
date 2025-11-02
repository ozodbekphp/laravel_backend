<?php

namespace App\Providers;

use App\Interface\UserInterface;
use App\Repositoriy\UserRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->singleton(UserInterface::class , UserRepository::class);
    }
}
