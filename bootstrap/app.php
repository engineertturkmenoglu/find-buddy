<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectUsersTo('/');
        $middleware->alias(['admin' => \App\Http\Middleware\AdminMiddleware::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function ($response, ?\Throwable $e, Request $request) {
            if ($e instanceof TooManyRequestsHttpException && $request->expectsJson() === false) {
                return redirect()->back()
                    ->withInput($request->except('password'))
                    ->withErrors(['throttle' => 'Cok fazla deneme. Lutfen biraz bekleyip tekrar deneyin.']);
            }

            return $response;
        });
    })->create();
