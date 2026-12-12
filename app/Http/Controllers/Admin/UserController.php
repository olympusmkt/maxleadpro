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
     * Lista todos os usuários da agência atual.
     */
    public function index()
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Acesso negado. Apenas administradores podem gerenciar usuários.');
        }

        $tenantId = auth()->user()->current_tenant_id;
        
        $users = User::whereHas('tenants', function($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId);
        })->orderBy('name', 'asc')->get();
        
        $recentExtractions = \App\Models\LeadAudit::with('operator')->latest()->take(10)->get();
        $recentGenerations = \App\Models\GeneratedPage::with(['operator', 'lead'])->latest()->take(10)->get();

        return view('admin.users.index', compact('users', 'recentExtractions', 'recentGenerations'));
    }

    /**
     * Cadastra ou convida um operador/usuário para a agência.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Acesso negado.');
        }

        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $tenantId = auth()->user()->current_tenant_id;
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'current_tenant_id' => $tenantId
            ]);
        }

        // Attach to tenant if not already attached
        if (!$user->tenants()->where('tenant_id', $tenantId)->exists()) {
            $user->tenants()->attach($tenantId, ['role' => 'operator']);
            return redirect()->route('admin.users')->with('success', 'Usuário adicionado à agência com sucesso!');
        }

        return redirect()->route('admin.users')->with('error', 'Este usuário já faz parte desta agência.');
    }

    /**
     * Remove o acesso de um usuário à agência atual.
     */
    public function destroy(User $user)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Acesso negado.');
        }

        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Você não pode excluir a si mesmo.');
        }

        $tenantId = auth()->user()->current_tenant_id;
        $user->tenants()->detach($tenantId);

        if ((int) $user->current_tenant_id === (int) $tenantId) {
            $fallbackTenantId = $user->tenants()->value('tenants.id');
            $user->update(['current_tenant_id' => $fallbackTenantId]);
        }
        
        return redirect()->back()->with('success', 'Acesso do usuário removido desta agência.');
    }
}
