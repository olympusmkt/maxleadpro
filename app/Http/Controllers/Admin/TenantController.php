<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function switch(Request $request, $tenantId)
    {
        $user = auth()->user();

        // Check if user belongs to the requested tenant
        if ($user->tenants()->where('tenant_id', $tenantId)->exists()) {
            $user->update(['current_tenant_id' => $tenantId]);
            return redirect()->route('admin.dashboard')->with('success', 'Agência alterada com sucesso!');
        }

        return redirect()->back()->with('error', 'Você não tem acesso a esta agência.');
    }
}
