<?php

use App\Http\Middleware\PreviewHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\SetLanguage::class);
        $middleware->append(\App\Http\Middleware\StudioTranslations::class);
        $middleware->append(PreviewHeaders::class);
        $middleware->append(\App\Http\Middleware\PageNarration::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {})
    ->create();
