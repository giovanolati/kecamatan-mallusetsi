<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->web(append: [
            \App\Http\Middleware\AuthenticateJwtIfPresent::class,
            \App\Http\Middleware\CitizenIdleTimeout::class,
            \App\Http\Middleware\CheckMaintenanceMode::class,
        ]);
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'jwt.auth' => \App\Http\Middleware\JwtAuthenticate::class,
            'jwt.role' => \App\Http\Middleware\RoleMiddleware::class,
            'prevent.admin.public' => \App\Http\Middleware\PreventAdminFromPublicWebsite::class,
            'markdown.negotiate' => \App\Http\Middleware\ServeMarkdownWhenRequested::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
