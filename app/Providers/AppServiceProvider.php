<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider {

    public function register(): void {
    }
    public function boot(): void {
    }
    public static function redirectTo(): string {
        if ( auth()->user()->role === 'admin' ) {
            return '/admin';
        } elseif ( auth()->user()->role === 'user' ) {
            return '/user';
        }
    }

}
