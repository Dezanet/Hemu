<?php
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class AuthController extends Controller
{
public function showLogin()
{
return view('auth.login');
}


public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required','email'],
        'password' => ['required','string'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        $role = Auth::user()->role->value ?? Auth::user()->role;

        return match ($role) {
            'GERENTE'    => redirect()->route('gerente.home'),
            'ENFERMEIRO' => redirect()->route('enfermeiro.home'),
            'COLETOR'    => redirect()->route('coletor.home'),
            default      => redirect()->route('home'),
        };
    }
    
    return back()->withErrors(['email' => 'Credenciais inválidas.'])->onlyInput('email');
}

public function logout(Request $request)
{
Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();
return redirect()->route('login');
}
}