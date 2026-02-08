<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed roles
        $this->artisan('db:seed', ['--class' => 'RolesSeeder']);
    }

    public function test_super_admin_has_all_permissions(): void
    {
        $superAdmin = User::factory()->create(['is_super_admin' => true]);
        $superAdmin->assignRole('Super Admin');

        $this->assertTrue($superAdmin->hasRole('Super Admin'));
        $this->assertTrue($superAdmin->isSuperAdmin());
    }

    public function test_factory_manager_has_correct_role(): void
    {
        $tenant = Tenant::create([
            'name' => 'Test Factory',
            'domain' => 'test.com',
            'subdomain' => 'test',
            'is_active' => true,
        ]);
        $manager = User::factory()->create([
            'tenant_id' => $tenant->id,
            'is_super_admin' => false,
        ]);

        $manager->assignRole('مدير المصنع');

        $this->assertTrue($manager->hasRole('مدير المصنع'));
        $this->assertFalse($manager->isSuperAdmin());
        $this->assertEquals($tenant->id, $manager->tenant_id);
    }

    public function test_project_manager_has_correct_permissions(): void
    {
        $tenant = Tenant::create([
            'name' => 'Test Factory',
            'domain' => 'test2.com',
            'subdomain' => 'test2',
            'is_active' => true,
        ]);
        $projectManager = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        $projectManager->assignRole('مدير المشروع');

        $this->assertTrue($projectManager->hasRole('مدير المشروع'));
        $this->assertTrue($projectManager->can('view production'));
        $this->assertTrue($projectManager->can('create production'));
        $this->assertFalse($projectManager->can('manage users'));
    }

    public function test_monitor_has_view_only_permissions(): void
    {
        $tenant = Tenant::create([
            'name' => 'Test Factory',
            'domain' => 'test3.com',
            'subdomain' => 'test3',
            'is_active' => true,
        ]);
        $monitor = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        $monitor->assignRole('مراقب المشروع');

        $this->assertTrue($monitor->hasRole('مراقب المشروع'));
        $this->assertTrue($monitor->can('view production'));
        $this->assertTrue($monitor->can('view reports'));
        $this->assertFalse($monitor->can('create production'));
        $this->assertFalse($monitor->can('manage users'));
    }

    public function test_worker_has_limited_permissions(): void
    {
        $tenant = Tenant::create([
            'name' => 'Test Factory',
            'domain' => 'test4.com',
            'subdomain' => 'test4',
            'is_active' => true,
        ]);
        $worker = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        $worker->assignRole('عامل');

        $this->assertTrue($worker->hasRole('عامل'));
        $this->assertTrue($worker->can('view raw materials'));
        $this->assertTrue($worker->can('view products'));
        $this->assertFalse($worker->can('create products'));
        $this->assertFalse($worker->can('view reports'));
    }

    public function test_user_belongs_to_tenant(): void
    {
        $tenant = Tenant::create([
            'name' => 'Test Factory',
            'domain' => 'test5.com',
            'subdomain' => 'test5',
            'is_active' => true,
        ]);
        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        $this->assertNotNull($user->tenant);
        $this->assertEquals($tenant->id, $user->tenant->id);
    }

    public function test_super_admin_has_no_tenant(): void
    {
        $superAdmin = User::factory()->create([
            'is_super_admin' => true,
            'tenant_id' => null,
        ]);

        $this->assertNull($superAdmin->tenant);
        $this->assertTrue($superAdmin->isSuperAdmin());
    }
}
