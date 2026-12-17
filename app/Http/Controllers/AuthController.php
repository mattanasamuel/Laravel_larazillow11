<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Nette\Schema\ValidationException;

class AuthController extends Controller
{
    public function vwLogin(){
        return inertia('Auth/Login');
    }

    public function login(Request $request){ //signing in the user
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
        $name = (User::where('email', $request->get('email'))->first())->name;
        //dd($name);
        $request->session()->regenerate(); //evito attacchi session fixation
        return redirect('/listing')->with([
            'message' => 'welcome in ' . $name . '!',
            'type' => 'success'
        ]);

        //se alcune pagine necessitano dell'utente autenticato esse mostrano
        //la pagina di login, una volta effettuato l'accesso l'utente viene ridirezionato in automatico alla
        //pagina richiesta prima
        //
        // la richiesta get a /listing, ora contiene in sessione l'id utente
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        /*
        return inertia('Index/Index', [
            'loggedOut' => true,
        ]); */

        return redirect('/logout')->with([
            'message' => 'successfully logged out!',
            'type' => 'success'
        ]);
    }

    public function vwRegister(Request $request){
        return inertia('Auth/Register');
    }

    public function register(Request $request){
        $validated = $request->validate([ //in caso di fallimento fa redirect alla pagina precedente in modo automatico salvando delle props flash dentro il form
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed' //serve password_confirmation, se uso nomi diversi faccio confirmed:nome
        ],//la password da laravel 10+ è hashata automaticamente
        [
            'password.confirmed' => 'the passwords doesnt\' match' //messaggio personalizzato
        ]
        );
        $user = User::query()->create($validated);
        Auth::login($user);
        return redirect()->route('listing.index');
    }
}
