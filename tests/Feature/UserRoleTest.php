<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Support\FactoryRoles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('db:seed', ['--class' => 'RolesSeeder']);
    }

    public function test_super_admin_has_all_permissions(): void
    {
        setPermissionsTeamId(0);
        $superAdmin = User::factory()->create(['is_super_admin' => true, 'tenant_id' => null]);
        $superAdmin->assignRole('Super Admin');

        $this->assertTrue($superAdmin->hasRole('Super Admin'));
        $this->assertTrue($superAdmin->isSuperAdmin());
        $this->assertTrue($superAdmin->can('manage users'));
    }

    public function test_factory_owner_role_is_scoped_to_tenant(): void
    {
        $tenant = Tenant::create([
            'name' => 'Test Factory',
            'domain' => 'test.com',
            'subdomain' => 'test',
            'is_active' => true,
        ]);

        setPermissionsTeamId($tenant->id);
        $ownerRole = Role::firstOrCreate(
            ['name' => FactoryRoles::OWNER, 'guard_name' => 'web', 'tenant_id' => $tenant->id],
        );
        $ownerRole->syncPermissions(Permission::all());

        $manager = User::factory()->create([
            'tenant_id' => $tenant->id,
            'is_super_admin' => false,
        ]);
        $manager->assignRole($ownerRole);

        $this->assertTrue($manager->hasRole(FactoryRoles::OWNER));
        $this->assertFalse($manager->isSuperAdmin());
        $this->assertEquals($tenant->id, $manager->tenant_id);
        $this->assertTrue($manager->can('manage users'));
    }

    public function test_tenant_custom_role_respects_permissions(): void
    {
        $tenant = Tenant::create([
            'name' => 'Test Factory',
            'domain' => 'test2.com',
            'subdomain' => 'test2',
            'is_active' => true,
        ]);

        setPermissionsTeamId($tenant->id);
        $role = Role::create([
            'name' => 'مشرف إنتاج',
            'guard_name' => 'web',
            'tenant_id' => $tenant->id,
        ]);
        $role->givePermissionTo(['view production', 'view reports']);

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole($role);

        setPermissionsTeamId($tenant->id);
        $this->assertTrue($user->hasRole('مشرف إنتاج'));
        $this->assertTrue($user->can('view production'));
        $this->assertFalse($user->can('manage users'));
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
