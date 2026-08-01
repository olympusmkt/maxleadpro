<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Agency;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class Sprint1Test extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_an_agency_and_assign_to_user(): void
    {
        $agency = Agency::create([
            'name' => 'MaxLeadPro Agency',
            'document' => '12345678901234',
            'email' => 'contact@agency.com',
            'phone' => '1234567890',
            'active' => true,
        ]);

        $this->assertDatabaseHas('agencies', [
            'name' => 'MaxLeadPro Agency',
        ]);

        $user = User::factory()->create([
            'agency_id' => $agency->id,
            'name' => 'Admin User',
        ]);

        $this->assertEquals($agency->id, $user->agency->id);
    }

    public function test_it_can_assign_roles_and_permissions_to_user(): void
    {
        $user = User::factory()->create();
        
        $role = Role::create(['name' => 'Admin']);
        $permission = Permission::create(['name' => 'manage-leads']);
        
        $role->givePermissionTo($permission);
        $user->assignRole('Admin');

        $this->assertTrue($user->hasRole('Admin'));
        $this->assertTrue($user->hasPermissionTo('manage-leads'));
    }
}
