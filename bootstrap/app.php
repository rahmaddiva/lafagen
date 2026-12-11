<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Di balik tunnel HTTPS lokal (cloudflared/ngrok di 127.0.0.1), percayai
        // proxy loopback agar X-Forwarded-Proto=https dihormati → URL aset jadi
        // https:// (bukan http://), menghindari mixed content & PWA gagal install.
        $middleware->trustProxies(
            at: ['127.0.0.1', '::1'],
            headers: \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO,
        );

        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
        ]);
        $middleware->alias([
            'community' => \App\Http\Middleware\EnsureCommunity::class,
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
        ]);
        $middleware->redirectGuestsTo(
            fn (\Illuminate\Http\Request $request) => '/'.($request->route('community') ?? 'fad').'/login'
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
