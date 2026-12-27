<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('auth.palavra-passe');
    }

    public function update(Request $request)
    {
        $dados = $request->validate([
            'atual' => ['required', 'current_password'],
            'password' => ['required', 'max:72', 'confirmed', 'different:atual', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $request->user()->update([
            'password' => $dados['password'],
            'alterar_password' => false,
            'password_temporaria_expira_em' => null,
        ]);
        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
