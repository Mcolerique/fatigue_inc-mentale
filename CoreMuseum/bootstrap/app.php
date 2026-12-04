<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Session expirée (jeton CSRF invalide, erreur 419) : plutôt que la page "Page Expired",
        // on renvoie l'utilisateur sur sa page avec une explication. La popup de connexion
        // est rouverte sur le bon onglet avec l'identifiant déjà saisi.
        $exceptions->render(function (HttpException $exception, Request $request) {
            if ($exception->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }

            $redirect = back()
                ->withInput($request->except(['_token', 'mot_de_passe', 'mot_de_passe_confirmation']))
                ->with('sessionExpiree', 'Votre session a expiré, veuillez réessayer.');

            return match (true) {
                $request->routeIs('login.submit') => $redirect->with('authTab', 'login'),
                $request->routeIs('register') => $redirect->with('authTab', 'register'),
                default => $redirect,
            };
        });
    })->create();
