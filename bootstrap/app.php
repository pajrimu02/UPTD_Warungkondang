<?php

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\PastikanAkunAktif;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['role' => EnsureRole::class]);
        $middleware->appendToGroup('web', PastikanAkunAktif::class);

        $middleware->redirectUsersTo(fn () => match (Auth::user()?->role) {
            'admin' => route('admin.dashboard'),
            'ketua', 'kepala' => route('ketua.dashboard'),
            default => route('user.dashboard'),
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
