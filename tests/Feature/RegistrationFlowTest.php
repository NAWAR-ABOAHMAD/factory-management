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

class RegistrationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_registration_flow(): void
    {
        // Seed roles first
        $this->artisan('db:seed', ['--class' => 'RolesSeeder']);
        
        // Step 1: Super Admin creates registration code
        $superAdmin = User::factory()->create(['is_super_admin' => true]);
        $superAdmin->assignRole('Super Admin');

        $this->actingAs($superAdmin);

        $code = RegistrationCode::create([
            'code' => 'FLOW1234',
            'name' => 'Flow Test Factory',
            'is_active' => true,
            'created_by' => $superAdmin->id,
        ]);

        $this->assertTrue($code->isValid());

        // Step 2: Factory submits registration request
        $this->post('/logout');
        
        $response = $this->post('/register', [
            'name' => 'Factory Manager',
            'email' => 'manager@flowtest.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'registration_code' => 'FLOW1234',
            'factory_name' => 'Flow Test Factory',
            'phone' => '1234567890',
            'domain' => 'flowtest.com',
            'subdomain' => 'flowtest',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHas('success');

        $request = TenantRegistrationRequest::where('email', 'manager@flowtest.com')->first();
        $this->assertNotNull($request);
        $this->assertEquals('pending', $request->status);

        // Step 3: Super Admin approves request
        $this->actingAs($superAdmin);

        // Simulate approval action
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
            ['name' => FactoryRoles::OWNER, 'guard_name' => 'web', 'tenant_id' => $tenant->id],
        );
        $ownerRole->syncPermissions(Permission::all());
        $user->assignRole($ownerRole);

        $request->update([
            'status' => 'approved',
            'tenant_id' => $tenant->id,
            'reviewed_by' => $superAdmin->id,
            'reviewed_at' => now(),
        ]);

        $code->incrementUsage();

        // Verify everything was created
        $this->assertDatabaseHas('tenants', [
            'name' => 'Flow Test Factory',
            'domain' => 'flowtest.com',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'manager@flowtest.com',
            'tenant_id' => $tenant->id,
        ]);

        $this->assertEquals('approved', $request->fresh()->status);
        $this->assertEquals(1, $code->fresh()->used_count);
    }

    public function test_registration_page_is_accessible(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Auth/Register'));
    }

    public function test_registration_requires_all_required_fields(): void
    {
        $response = $this->post('/register', []);

        $response->assertSessionHasErrors([
            'name',
            'email',
            'password',
            'registration_code',
            'factory_name',
        ]);
    }

    public function test_password_confirmation_must_match(): void
    {
        $code = RegistrationCode::create([
            'code' => 'PASS1234',
            'is_active' => true,
        ]);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => 'password123',
            'password_confirmation' => 'different123',
            'registration_code' => 'PASS1234',
            'factory_name' => 'Test Factory',
        ]);

        $response->assertSessionHasErrors(['password']);
    }

    public function test_email_must_be_unique(): void
    {
        $code = RegistrationCode::create([
            'code' => 'UNIQUE1',
            'is_active' => true,
        ]);

        User::factory()->create(['email' => 'existing@test.com']);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'existing@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'registration_code' => 'UNIQUE1',
            'factory_name' => 'Test Factory',
        ]);

        $response->assertSessionHasErrors(['email']);
    }
}
