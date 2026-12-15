<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');

            if (! $this->app->runningInConsole()) {
                try {
                    if (Schema::hasTable('users') && User::query()->count() === 0) {
                        Artisan::call('db:seed', ['--force' => true]);
                    }
                } catch (\Throwable) {
                    // Lewati jika database belum termigrasi
                }
            }
        }
    }
}
