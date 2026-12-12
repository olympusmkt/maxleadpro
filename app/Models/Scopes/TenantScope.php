<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (! auth()->check()) {
            return;
        }

        $tenantId = auth()->user()?->current_tenant_id;
        if ($tenantId) {
            $builder->where($model->getTable() . '.tenant_id', $tenantId);
        } else {
            // Fail-closed apenas para usuários autenticados sem agência vinculada
            // (não afeta CLI, webhooks ou rotas públicas de páginas geradas).
            $builder->whereRaw('1 = 0');
        }
    }
}
