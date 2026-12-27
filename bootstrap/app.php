<?php

use App\Http\Middleware\EnsureRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $trustedProxies = env('TRUSTED_PROXIES');

        if (is_string($trustedProxies) && $trustedProxies !== '') {
            $remoteAddress = $_SERVER['REMOTE_ADDR'] ?? null;
            $trustedProxyAddresses = [];

            foreach (array_map('trim', explode(',', $trustedProxies)) as $trustedProxy) {
                if ($trustedProxy === '*' || $trustedProxy === 'REMOTE_ADDR') {
                    if (is_string($remoteAddress) && $remoteAddress !== '') {
                        $trustedProxyAddresses[] = $remoteAddress;
                    }

                    continue;
                }

                if ($trustedProxy !== '') {
                    $trustedProxyAddresses[] = $trustedProxy;
                }
            }

            if ($trustedProxyAddresses !== []) {
                $middleware->trustProxies(at: $trustedProxyAddresses);
            }
        }

        $middleware->alias([
            'role' => EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
