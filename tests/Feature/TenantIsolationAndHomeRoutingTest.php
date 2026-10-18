<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Support\FactoryRoles;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TenantIsolationAndHomeRoutingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesSeeder']);
    }

    public function test_factory_user_only_sees_own_tenant_products(): void
    {
        [$tenantA, $userA] = $this->factoryUserWithRole('a.com', 'a', 'view products', 'create products');
        [$tenantB, $userB] = $this->factoryUserWithRole('b.com', 'b', 'view products');

        TenantContext::using($tenantA->id, fn () => Product::create(['name' => 'Product A']));
        TenantContext::using($tenantB->id, fn () => Product::create(['name' => 'Product B']));

        $this->actingAs($userA);
        $this->assertEquals(['Product A'], Product::query()->orderBy('name')->pluck('name')->all());

        $this->actingAs($userB);
        $this->assertEquals(['Product B'], Product::query()->orderBy('name')->pluck('name')->all());
    }

    public function test_factory_inertia_routes_redirect_to_factory_panel(): void
    {
        [, $user] = $this->factoryUserWithRole('view.com', 'viewonly', 'view products');

        $this->actingAs($user)->get('/products')->assertRedirect('/factory');
        $this->actingAs($user)->get('/products/create')->assertRedirect('/factory');
        $this->actingAs($user)->post('/products', ['name' => 'Nope'])->assertRedirect('/factory');
    }

    public function test_super_admin_is_redirected_away_from_factory_inertia_routes(): void
    {
        setPermissionsTeamId(0);
        $admin = User::factory()->create([
            'is_super_admin' => true,
            'tenant_id' => null,
        ]);
        $admin->assignRole('Super Admin');

        $this->actingAs($admin)->get('/products')->assertRedirect('/admin');
    }

    public function test_platform_page_lookup_does_not_return_tenant_page(): void
    {
        $tenant = Tenant::create([
            'name' => 'Factory',
            'domain' => 'factory.test',
            'subdomain' => 'factory',
            'is_active' => true,
        ]);

        Page::create([
            'tenant_id' => $tenant->id,
            'slug' => 'about',
            'title' => 'Tenant About',
            'content' => 'tenant',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $this->assertNull(Page::findBySlug('about', null));
        $this->get('/page/about')->assertNotFound();

        Page::create([
            'tenant_id' => null,
            'slug' => 'platform-about',
            'title' => 'Platform About',
            'content' => 'platform',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $this->get('/page/platform-about')->assertOk();
    }

    public function test_two_tenants_can_share_the_same_page_slug(): void
    {
        $tenantA = Tenant::create([
            'name' => 'A',
            'domain' => 'a-slug.test',
            'subdomain' => 'aslug',
            'is_active' => true,
        ]);
        $tenantB = Tenant::create([
            'name' => 'B',
            'domain' => 'b-slug.test',
            'subdomain' => 'bslug',
            'is_active' => true,
        ]);

        Page::create([
            'tenant_id' => $tenantA->id,
            'slug' => 'about',
            'title' => 'About A',
            'content' => 'a',
            'is_published' => true,
            'sort_order' => 1,
        ]);
        Page::create([
            'tenant_id' => $tenantB->id,
            'slug' => 'about',
            'title' => 'About B',
            'content' => 'b',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $this->assertSame('About A', Page::findBySlug('about', $tenantA->id)?->title);
        $this->assertSame('About B', Page::findBySlug('about', $tenantB->id)?->title);
    }

    public function test_custom_domain_root_renders_tenant_home(): void
    {
        $tenant = Tenant::create([
            'name' => 'Acme Factory',
            'domain' => 'acme.test',
            'subdomain' => 'acme',
            'is_active' => true,
        ]);

        $this->get('http://acme.test/')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('TenantHome')
                ->where('tenant.id', $tenant->id)
                ->where('homeUrl', '/'));
    }

    public function test_localhost_root_renders_platform_home(): void
    {
        Tenant::create([
            'name' => 'Acme Factory',
            'domain' => 'acme.test',
            'subdomain' => 'acme',
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Home'));
    }

    public function test_preview_path_still_renders_tenant_home(): void
    {
        $tenant = Tenant::create([
            'name' => 'Acme Factory',
            'domain' => null,
            'subdomain' => 'acme',
            'is_active' => true,
        ]);

        $this->get('/t/acme')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('TenantHome')
                ->where('tenant.id', $tenant->id));
    }

    public function test_factory_user_login_redirects_to_factory_panel(): void
    {
        [, $user] = $this->factoryUserWithRole('login-factory.test', 'loginfactory');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/factory');
    }

    public function test_inertia_login_issues_full_page_redirect_to_factory_panel(): void
    {
        [, $user] = $this->factoryUserWithRole('inertia-login.test', 'inertialogin');

        $this->withHeaders(['X-Inertia' => 'true'])
            ->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertStatus(409)
            ->assertHeader('X-Inertia-Location', url('/factory'));
    }

    public function test_super_admin_login_redirects_to_admin_panel(): void
    {
        setPermissionsTeamId(0);
        $admin = User::factory()->create([
            'is_super_admin' => true,
            'tenant_id' => null,
        ]);
        $admin->assignRole('Super Admin');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin');
    }

    public function test_super_admin_can_open_cms_pages_index(): void
    {
        setPermissionsTeamId(0);
        $admin = User::factory()->create([
            'is_super_admin' => true,
            'tenant_id' => null,
        ]);
        $admin->assignRole('Super Admin');

        Page::create([
            'tenant_id' => null,
            'slug' => 'about',
            'title' => 'من نحن',
            'content' => '<p>حول المنصّة</p>',
            'template' => 'about',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($admin)->get('/admin/pages')->assertOk();
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->get('/page/about')->assertOk();
    }

    /**
     * @return array{0: Tenant, 1: User}
     */
    private function factoryUserWithRole(string $domain, string $subdomain, string ...$permissions): array
    {
        $tenant = Tenant::create([
            'name' => $subdomain.' factory',
            'domain' => $domain,
            'subdomain' => $subdomain,
            'is_active' => true,
        ]);

        setPermissionsTeamId($tenant->id);
        $role = Role::create([
            'name' => FactoryRoles::OWNER.'-'.$subdomain,
            'guard_name' => 'web',
            'tenant_id' => $tenant->id,
        ]);
        $role->syncPermissions($permissions === [] ? Permission::all() : $permissions);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'is_super_admin' => false,
        ]);
        $user->assignRole($role);

        return [$tenant, $user];
    }
}
