<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Digite seu e-mail.',
            'email.email' => 'Digite um e-mail válido.',
            'password.required' => 'Digite sua senha.',
        ]);

        // if (Auth::attempt($credentials)) {
        //     $request->session()->regenerate();
        //     return redirect()->intended('/admhome');
        // }

        // if (Auth::attempt($credentials)) {
        //     $request->session()->regenerate();
        //     return redirect('/cadastrar');
        // }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/rgehome');
        }


        return back()->withErrors([
            'email' => 'E-mail ou senha incorretos.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
