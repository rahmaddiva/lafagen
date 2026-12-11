<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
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
        // Tautan reset password memakai URL global (bukan prefix komunitas),
        // karena email unik lintas komunitas dan user bisa jadi tidak sedang
        // berada di area komunitasnya saat membuka email.
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return url('/reset-password/'.$token.'?email='.urlencode($notifiable->getEmailForPasswordReset()));
        });
    }
}
