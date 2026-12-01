<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Di belakang tunnel/ngrok: pakai X-Forwarded-* agar URL yang dibuat tetap https.
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response, Throwable $error, Request $request) {
            if ($request->expectsJson() || $response instanceof StreamedResponse) {
                return $response;
            }

            $status = $response->getStatusCode();
            $component = match ($status) {
                403 => 'Errors/Forbidden',
                404 => 'Errors/NotFound',
                default => null,
            };

            if (! $component) {
                return $response;
            }

            $message = $error->getMessage();
            $message = in_array($message, ['', 'This action is unauthorized.'], true) ? null : $message;

            return Inertia::render($component, array_filter(['message' => $message]))
                ->toResponse($request)
                ->setStatusCode($status);
        });
    })->create();