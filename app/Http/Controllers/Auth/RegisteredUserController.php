<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        abort_unless((bool) config('services.platform.allow_public_register', false), 403, 'O cadastro público está desabilitado. Solicite acesso ao administrador.');

        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless((bool) config('services.platform.allow_public_register', false), 403, 'O cadastro público está desabilitado. Solicite acesso ao administrador.');

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Create a default Tenant (Agency) for the new user
        $tenant = \App\Models\Tenant::create([
            'name' => 'Agência de ' . $user->name,
        ]);

        // Attach the user as admin of their own tenant
        $user->tenants()->attach($tenant->id, ['role' => 'admin']);
        
        // Set it as their active tenant
        $user->update(['current_tenant_id' => $tenant->id]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('admin.dashboard', absolute: false));
    }
}
