<?php

use App\Events\AssetBastCompleted;
use App\Http\Middleware\ForcePasswordChange;
use App\Http\Middleware\RoleMiddleware;
use App\Listeners\SendAssetRegistrationNotification;
use App\Models\User;
use App\Observers\UserObserver;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Runs on every authenticated web request; redirects to forced
        // password-change page if the user's must_change_password flag is true.
        $middleware->appendToGroup('web', [
            ForcePasswordChange::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->booted(function () {
        // Register model observers
        User::observe(UserObserver::class);
        
        // Register event listeners
        \Illuminate\Support\Facades\Event::listen(
            AssetBastCompleted::class,
            SendAssetRegistrationNotification::class,
        );
    })
    ->create();
