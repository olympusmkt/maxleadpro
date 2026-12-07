<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $tenant = Tenant::first() ?? Tenant::create([
            'name' => 'Agência Padrão',
        ]);

        $user = User::updateOrCreate(
            ['email' => 'admin@insanemarketing.com.br'],
            [
                'name' => 'Insane Marketing',
                'password' => Hash::make('Vixidoido1'),
                'current_tenant_id' => $tenant->id,
            ]
        );

        $user->forceFill([
            'role' => 'admin',
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $user->tenants()->syncWithoutDetaching([
            $tenant->id => ['role' => 'admin'],
        ]);
    }
}
