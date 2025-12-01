<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create()
    {
        // Mesmos papéis que você usa no sistema
        $roles = ['GERENTE', 'ENFERMEIRO', 'COLETOR'];

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => ['required','string','min:3','max:120'],
            'email'                 => ['required','string','email','max:190', 'unique:users,email'],
            'role'                  => ['required', Rule::in(['GERENTE','ENFERMEIRO','COLETOR'])],
            'password'              => ['required','string','min:8','max:120','confirmed'], // exige password_confirmation
            'password_confirmation' => ['required','string','min:8','max:120'],
        ], [
            'email.unique'          => 'Este e-mail já está cadastrado.',
            'role.in'               => 'Selecione um papel válido.',
            'password.confirmed'    => 'As senhas não coincidem.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'role'     => $data['role'],         // <- exige a coluna role em users
            'password' => Hash::make($data['password']),
        ]);

        return redirect()
            ->route('gerente.home') // ou outra rota de destino
            ->with('success', "Usuário {$user->name} cadastrado com sucesso!");
    }
}
