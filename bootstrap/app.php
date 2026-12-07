<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\ContentSecurityPolicy;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
         $middleware->web(replace: [
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class
                => \App\Http\Middleware\CsrfWithoutCookie::class,
        ]);
        
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(ContentSecurityPolicy::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
