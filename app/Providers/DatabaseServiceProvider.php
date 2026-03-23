<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseServiceProvider extends ServiceProvider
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
        // Set default string length for PostgreSQL
        Schema::defaultStringLength(191);

        // Enable foreign key constraints for PostgreSQL
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
