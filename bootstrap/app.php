<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use App\Http\Middleware\RoleMiddleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi formulir telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.',
                ], 419);
            }

            if ($request->user()) {
                return redirect()->back()->with('error', 'Sesi formulir sempat kedaluwarsa dan telah diperbarui otomatis. Silakan kirim ulang formulir.');
            }

            return redirect()->route('login')->with('error', 'Sesi halaman login telah kedaluwarsa. Silakan masuk kembali.');
        });
    })->create();

if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL')) {
    $tmpStorage = '/tmp/storage';
    foreach ([
        $tmpStorage . '/app/private/dokumen_oas',
        $tmpStorage . '/app/public',
        $tmpStorage . '/fonts',
        $tmpStorage . '/framework/cache/data',
        $tmpStorage . '/framework/sessions',
        $tmpStorage . '/framework/testing',
        $tmpStorage . '/framework/views',
        $tmpStorage . '/logs',
    ] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }
    $app->useStoragePath($tmpStorage);
}

return $app;
