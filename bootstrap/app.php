<?php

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
        $middleware->trustProxies(at: '*');

        $middleware->validateCsrfTokens(except: [
            'logout',
            '*/logout',
            'admin/logout',
            '*/admin/logout',
        ]);

        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('admin*') ? route('admin.login') : route('site.login'));

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
            'customer' => \App\Http\Middleware\EnsureCustomer::class,
            'share.settings' => \App\Http\Middleware\ShareSettings::class,
            'set.locale' => \App\Http\Middleware\SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, Request $request) {
            if ($request->is('*logout*')) {
                return redirect()->route('site.home')->with('success', 'Logged out successfully.');
            }
            if ($request->is('admin*')) {
                return redirect()->route('admin.login')->with('error', 'Your session has expired. Please sign in again.');
            }
            return redirect()->route('site.home')->with('error', 'Your session has expired. Please try again.');
        });

        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419) {
                if ($request->is('*logout*')) {
                    return redirect()->route('site.home')->with('success', 'Logged out successfully.');
                }
                if ($request->is('admin*')) {
                    return redirect()->route('admin.login')->with('error', 'Your session has expired. Please sign in again.');
                }
                return redirect()->route('site.home')->with('error', 'Your session has expired. Please try again.');
            }
        });
    })->create();
