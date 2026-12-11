<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Confia no proxy do Render (HTTPS correto em URLs e redirecionamentos).
        $middleware->trustProxies(at: '*');
        // Visitantes sem login são enviados para a tela de login.
        $middleware->redirectGuestsTo(fn () => route('login'));
        // Usuários já logados que acessam /login vão para a agenda.
        $middleware->redirectUsersTo(fn () => route('bookings.index'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
