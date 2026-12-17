<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array //invia i props al frontend
    {
        return [
            ...parent::share($request),
            'flash' => [
                'id' => $request->session()->has('message') ? uniqid() : null, //genero un id casuale basandomi sul timestamp
                'message' => $request->session()->has('message') ? $request->session()->get('message') : null,
                'type' => $request->session()->has('type') ? $request->session()->get('type') : null,


                //'loggedOut' => $request->session()->get('loggedOut'),
                //'sessExpired' => $request->session()->get('message'),
            ], //dati passati con with => dati flash temporanei salvati nella sessione
            'user' => Auth::user() ? [
                'id' => $request->user()->id, //sono equivalenti
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ] : null, //dato persistente nella sessione, viene eliminato solo dal logout
        ];
    }
}
