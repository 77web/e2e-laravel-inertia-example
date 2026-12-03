<?php

namespace App\Providers;

use App\Services\Greeter\AfternoonGreeter;
use App\Services\Greeter\EveningGreeter;
use App\Services\Greeter\GreeterResolver;
use App\Services\Greeter\MorningGreeter;
use App\Services\Greeter\ZzzGreeter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->tag([
            MorningGreeter::class,
            AfternoonGreeter::class,
            EveningGreeter::class,
            ZzzGreeter::class,
        ], 'greeter');
        $this->app->when(GreeterResolver::class)
            ->needs('$greeters')
            ->giveTagged('greeter');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
