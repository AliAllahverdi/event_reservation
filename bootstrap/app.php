<?php

use App\Exceptions\ReservationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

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
		$exceptions->render(function (Throwable $e) {
			if ($e instanceof ReservationException) {
				return response()->json([
					'status' => false,
					'message' => $e->getMessage(),
				], ResponseAlias::HTTP_BAD_REQUEST);
			}
			
			return response()->json([
				'status' => false,
				'message' => 'Try later...',
			], ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
		});
    })->create();
