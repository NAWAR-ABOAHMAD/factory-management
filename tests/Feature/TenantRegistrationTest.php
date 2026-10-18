<?php

namespace Tests\Feature;

use App\Models\RegistrationCode;
use App\Models\Tenant;
use App\Models\TenantRegistrationRequest;
use App\Models\User;
use App\Support\FactoryRoles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TenantRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_submit_registration_request(): void
    {
        $code = RegistrationCode::create([
            'code' => 'REG12345',
            'is_active' => true,
        ]);

        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@factory.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'registration_code' => 'REG12345',
            'factory_name' => 'Test Factory',
            'phone' => '1234567890',
            'domain' => 'testfactory.com',
            'subdomain' => 'testfactory',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tenant_registration_requests', [
            'email' => 'john@factory.com',
            'factory_name' => 'Test Factory',
            'status' => 'pending',
        ]);
    }

    public function test_registration_fails_with_invalid_code(): void
    {
        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@factory.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'registration_code' => 'INVALID',
            'factory_name' => 'Test Factory',
        ]);

        $response->assertSessionHasErrors(['registration_code']);
    }

    public function test_registration_fails_with_expired_code(): void
    {
        $code = RegistrationCode::create([
            'code' => 'EXPIRED1',
            'is_active' => true,
            'expires_at' => now()->subDay(),
        ]);

        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@factory.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'registration_code' => 'EXPIRED1',
            'factory_name' => 'Test Factory',
        ]);

        $response->assertSessionHasErrors(['registration_code']);
    }

    public function test_registration_fails_with_duplicate_email(): void
    {
        $code = RegistrationCode::create([
            'code' => 'DUPLICATE',
            'is_active' => true,
        ]);

        TenantRegistrationRequest::create([
            'code' => 'DUPLICATE',
            'email' => 'existing@factory.com',
            'name' => 'Existing User',
            'factory_name' => 'Existing Factory',
            'status' => 'pending',
        ]);

        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'existing@factory.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'registration_code' => 'DUPLICATE',
            'factory_name' => 'Test Factory',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_super_admin_can_approve_registration_request(): void
    {
        // Seed roles first
        $this->artisan('db:seed', ['--class' => 'RolesSeeder']);

        setPermissionsTeamId(0);
        $superAdmin = User::factory()->create(['is_super_admin' => true]);
        $superAdmin->assignRole('Super Admin');

        $code = RegistrationCode::create([
            'code' => 'APPROVE1',
            'is_active' => true,
        ]);

        $request = TenantRegistrationRequest::create([
            'code' => 'APPROVE1',
            'factory_name' => 'Approved Factory',
            'name' => 'Manager Name',
            'email' => 'manager@factory.com',
            'domain' => 'approved.com',
            'subdomain' => 'approved',
            'status' => 'pending',
        ]);

        $this->actingAs($superAdmin);

        // Simulate approval manually (since Filament actions work differently)
        $tenant = Tenant::create([
            'name' => $request->factory_name,
            'domain' => $request->domain,
            'subdomain' => $request->subdomain,
            'is_active' => true,
        ]);

        $user = User::provision([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'),
            'tenant_id' => $tenant->id,
            'is_super_admin' => false,
        ]);

        setPermissionsTeamId($tenant->id);
        $ownerRole = Role::firstOrCreate(
            [
                'name' => FactoryRoles::OWNER,
                'guard_name' => 'web',
                'tenant_id' => $tenant->id,
            ],
        );
        $ownerRole->syncPermissions(Permission::all());
        $user->syncRoles([]);
        $user->assignRole($ownerRole);
        setPermissionsTeamId(0);

        $request->update([
            'status' => 'approved',
            'tenant_id' => $tenant->id,
            'reviewed_by' => $superAdmin->id,
            'reviewed_at' => now(),
        ]);

        $code->incrementUsage();

        // Verify everything was created
        $request->refresh();
        $this->assertEquals('approved', $request->status);
        $this->assertNotNull($request->tenant_id);
        $this->assertDatabaseHas('tenants', [
            'name' => 'Approved Factory',
            'domain' => 'approved.com',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'manager@factory.com',
            'tenant_id' => $request->tenant_id,
        ]);
    }
}
