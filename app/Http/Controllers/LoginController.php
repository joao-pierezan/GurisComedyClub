<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
            $usuario = Usuario::where('email', $credenciais['email'])->first();

            if ($usuario && $usuario->password === $credenciais['password']) {
                $usuario->password = Hash::make($credenciais['password']);
                $usuario->save();

                Auth::login($usuario);
                $request->session()->regenerate();
                return redirect()->intended(route('home'));
            }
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