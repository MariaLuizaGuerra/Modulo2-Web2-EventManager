<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', Rule::in([User::ADMIN, User::USER])],
        ]);

        if ($user->isMaster()) {
            return back()->withErrors(['role' => 'O Administrador Mestre não pode ser alterado.']);
        }

        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Nível de ' . $user->name . ' atualizado!');
    }
}
