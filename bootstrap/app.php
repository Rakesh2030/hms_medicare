<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => App\Http\Middleware\AdminMiddleware::class,
            'role' => Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);

        // Redirect unauthenticated users on the public site to the patient login page
        $middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
            // Admin panel paths redirect to admin login; everything else to patient login
            if ($request->is('admin*') || $request->is('appointment-requests*')
                || $request->is('patients*') || $request->is('doctors*')
                || $request->is('departments*') || $request->is('invoices*')
                || $request->is('staff*') || $request->is('admissions*')
                || $request->is('hospital-dashboard*') || $request->is('home-content*')) {
                return route('admin.login');
            }
            return route('patient.login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
