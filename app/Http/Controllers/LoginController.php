<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Mostra o formulário de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {
            if (Auth::attempt($credenciais)) {
                $request->session()->regenerate();
                return redirect()->intended(route('home'));
            }
        } catch (\RuntimeException) {
            // Senha armazenada no banco não está em formato Bcrypt válido
        }

        return back()->withErrors([
            'email' => 'Usuario ou senha incorretos',
        ])->onlyInput('email');
    }

    // Faz logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}