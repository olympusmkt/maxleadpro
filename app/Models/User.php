<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'current_tenant_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tenants()
    {
        return $this->belongsToMany(Tenant::class)->withPivot('role')->withTimestamps();
    }

    public function currentTenant()
    {
        return $this->belongsTo(Tenant::class, 'current_tenant_id');
    }

    public function isAdmin(): bool
    {
        if (! $this->current_tenant_id) {
            return false;
        }

        $tenant = $this->tenants()->where('tenant_id', $this->current_tenant_id)->first();

        return $tenant && $tenant->pivot->role === 'admin';
    }

    /**
     * Super-Admin da plataforma (ações globais: settings.json, FileEditApplier,
     * diagnósticos globais, acervo global de setores).
     * Se SUPER_ADMIN_EMAILS estiver definido, exige match exato do e-mail.
     * Caso contrário, restringe a admins do tenant primário (#1) ou ambiente de teste.
     */
    public function isSuperAdmin(): bool
    {
        if (! $this->isAdmin()) {
            return false;
        }

        $allowlist = (array) config('services.platform.super_admin_emails', []);
        if ($allowlist !== []) {
            return in_array(strtolower((string) $this->email), $allowlist, true);
        }

        if (app()->runningUnitTests()) {
            return true;
        }

        return (int) $this->current_tenant_id === 1;
    }
}
