<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Nette\Schema\ValidationException;

class AuthController extends Controller
{
    public function create(){
        return inertia('Auth/Login');
    }

    public function store(Request $request){ //signing in the user
        //dd($request);
        if(!Auth::attempt($request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]), $request->remember)) //l'utente sceglie se mantenere o meno la sessione
        {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => 'Authentication failed' //custom validation error
            ]);
        }
        $request->session()->regenerate();
        return redirect('/listing');

        //se alcune pagine necessitano dell'utente autenticato esse mostrano
        //la pagina di login, una volta effettuato l'accesso l'utente viene ridirezionato in automatico alla
        //pagina richiesta prima
        //
        // la richiesta get a /listing, ora contiene in sessione l'id utente
    }
    public function destroy(){
        Auth::logout();
        return redirect('/');
    }
}
