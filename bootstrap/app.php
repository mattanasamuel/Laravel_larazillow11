<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\HandleInertiaRequests;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);
        //$middleware->redirectGuestsTo('listing');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response){
            if($response->getStatusCode() === 419){
                return redirect()->route('login.view')->with([
                    'message' => 'La sessione è scaduta, effettua nuovamente l\'accesso',
                    'type' => 'error'
                ]);
            }
            if($response->getStatusCode() === 403){
                return redirect()->back()->with([
                    'message' => 'non autorizzato',
                    'type' => 'error'
                ]);
            }
            if($response->getStatusCode() === 500){
                return redirect()->back()->with([
                    'message' => 'si è verificato un errore',
                    'type' => 'error'
                ]);
            }
            return $response;
        });


    })->create();
