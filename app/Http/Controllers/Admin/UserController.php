<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Lista todos os usuários cadastrados.
     */
    public function index()
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Acesso negado. Apenas administradores podem gerenciar usuários.');
        }

        $users = User::orderBy('name', 'asc')->get();
        
        $recentExtractions = \App\Models\LeadAudit::with('operator')->latest()->take(10)->get();
        $recentGenerations = \App\Models\GeneratedPage::with(['operator', 'lead'])->latest()->take(10)->get();

        return view('admin.users.index', compact('users', 'recentExtractions', 'recentGenerations'));
    }

    /**
     * Cadastra um novo operador/usuário.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Acesso negado.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'operator' // Garante que novos criados por padrão são operadores
        ]);

        return redirect()->route('admin.users')->with('success', 'Operador cadastrado com sucesso!');
    }

    /**
     * Remove um usuário (menos a si próprio).
     */
    public function destroy(User $user)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Acesso negado.');
        }

        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Você não pode excluir a si mesmo.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Operador removido do sistema.');
    }
}
