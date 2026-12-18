<?php

use App\Http\Middleware\EnsureCompanyContext;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsurePlanFeature;
use App\Http\Middleware\EnsurePlatformAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\HandleCors;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(HandleCors::class);
        $middleware->alias(['permission' => EnsurePermission::class, 'platform' => EnsurePlatformAdmin::class, 'plan' => EnsurePlanFeature::class, 'company' => EnsureCompanyContext::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
