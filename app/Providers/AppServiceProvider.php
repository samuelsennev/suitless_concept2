<?php

namespace App\Providers;

use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        
        Schema::defaultStringLength(191);
        
        Inertia::share('auth.user', function(){{
            // if(Auth::user()->email_verified_at == null){
            //     $this->redirectVerifyEmail();
            // } else {
            // }
            return Auth::user();
        }});
    }

    // public function redirectVerifyEmail() {
    //     return EnsureEmailIsVerified::class;
    // }
}
