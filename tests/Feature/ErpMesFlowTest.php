<?php

namespace Tests\Feature;

use App\Exceptions\ManufacturingException;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\QualityInspection;
use App\Models\RawMaterial;
use App\Models\RawMaterialOrder;
use App\Models\RawMaterialOrderItem;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WorkCenter;
use App\Models\WorkOrder;
use App\Services\ManufacturingService;
use App\Support\FactoryRoles;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ErpMesFlowTest extends TestCase
{
    use RefreshDatabase;

    private ManufacturingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesSeeder']);
        $this->service = app(ManufacturingService::class);
    }

    public function test_release_consumes_bom_and_complete_adds_finished_goods(): void
    {
        [$tenant] = $this->factoryTenant();

        TenantContext::using($tenant->id, function () {
            [$product, $wood] = $this->seedManufacturingMaster(woodQty: 20);

            $workOrder = WorkOrder::create([
                'product_id' => $product->id,
                'quantity' => 3,
                'status' => 'draft',
            ]);

            $this->service->releaseWorkOrder($workOrder->fresh());
            $wood->refresh();
            $workOrder->refresh();

            $this->assertEquals(14.0, (float) $wood->quantity_available);
            $this->assertEquals('released', $workOrder->status);
            $this->assertSame(3, $workOrder->operations()->count());

            foreach ($workOrder->operations()->orderBy('sequence')->get() as $operation) {
                $this->service->completeOperation($operation, 3);
            }

            $this->service->completeWorkOrder($workOrder->fresh());
            $product->refresh();
            $workOrder->refresh();

            $this->assertEquals(3.0, (float) $product->quantity_on_hand);
            $this->assertEquals('completed', $workOrder->status);
        });
    }

    public function test_quality_fail_blocks_work_order_completion(): void
    {
        [$tenant] = $this->factoryTenant();

        TenantContext::using($tenant->id, function () {
            [$product] = $this->seedManufacturingMaster();

            $workOrder = WorkOrder::create([
                'product_id' => $product->id,
                'quantity' => 1,
                'status' => 'draft',
            ]);

            $this->service->releaseWorkOrder($workOrder->fresh());
            foreach ($workOrder->operations()->orderBy('sequence')->get() as $operation) {
                $this->service->completeOperation($operation, 1);
            }

            QualityInspection::create([
                'work_order_id' => $workOrder->id,
                'result' => 'fail',
                'inspected_qty' => 1,
                'failed_qty' => 1,
                'inspected_at' => now(),
            ]);

            $this->expectException(ManufacturingException::class);
            $this->service->completeWorkOrder($workOrder->fresh());
        });
    }

    public function test_sales_fulfillment_requires_stock_and_creates_invoice(): void
    {
        [$tenant] = $this->factoryTenant();

        TenantContext::using($tenant->id, function () {
            [$product] = $this->seedManufacturingMaster();
            $product->update(['quantity_on_hand' => 5, 'unit_price' => 100]);

            $customer = Customer::create(['name' => 'Buyer']);
            $order = SalesOrder::create([
                'customer_id' => $customer->id,
                'status' => 'draft',
                'order_date' => now(),
            ]);
            SalesOrderItem::create([
                'sales_order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 2,
                'unit_price' => 100,
                'total' => 200,
            ]);

            $this->service->confirmSalesOrder($order->fresh());
            $invoice = $this->service->fulfillSalesOrder($order->fresh());

            $this->assertEquals('issued', $invoice->status);
            $this->assertEquals(200.0, (float) $invoice->total);
            $this->assertEquals(3.0, (float) $product->fresh()->quantity_on_hand);
            $this->assertEquals('fulfilled', $order->fresh()->status);
        });
    }

    public function test_work_orders_are_isolated_per_tenant(): void
    {
        [$tenantA] = $this->factoryTenant('a.com', 'a');
        [$tenantB, $userB] = $this->factoryTenant('b.com', 'b');

        TenantContext::using($tenantA->id, function () {
            [$product] = $this->seedManufacturingMaster();
            WorkOrder::create([
                'product_id' => $product->id,
                'quantity' => 1,
                'status' => 'draft',
                'notes' => 'secret-a',
            ]);
        });

        $this->actingAs($userB);
        $this->assertSame(0, WorkOrder::query()->count());
        $this->assertFalse(WorkOrder::query()->where('notes', 'secret-a')->exists());
    }

    public function test_receive_purchase_order_increases_raw_material_stock(): void
    {
        [$tenant] = $this->factoryTenant();

        TenantContext::using($tenant->id, function () {
            $material = RawMaterial::create([
                'name' => 'خشب',
                'quantity_available' => 10,
                'unit' => 'm3',
                'min_quantity' => 1,
                'unit_cost' => 40,
            ]);
            $supplier = Supplier::create(['name' => 'مورد']);
            $order = RawMaterialOrder::create([
                'supplier_id' => $supplier->id,
                'status' => 'approved',
                'total' => 200,
                'order_date' => now(),
            ]);
            RawMaterialOrderItem::create([
                'raw_material_order_id' => $order->id,
                'raw_material_id' => $material->id,
                'quantity' => 5,
                'unit_price' => 40,
                'total' => 200,
            ]);

            $this->service->receivePurchaseOrder($order->fresh());

            $this->assertEquals(15.0, (float) $material->fresh()->quantity_available);
            $this->assertEquals('received', $order->fresh()->status);
        });
    }

    public function test_release_fails_when_bom_stock_is_insufficient(): void
    {
        [$tenant] = $this->factoryTenant();

        TenantContext::using($tenant->id, function () {
            [$product] = $this->seedManufacturingMaster(woodQty: 1);

            $workOrder = WorkOrder::create([
                'product_id' => $product->id,
                'quantity' => 10,
                'status' => 'draft',
            ]);

            $this->expectException(ManufacturingException::class);
            $this->service->releaseWorkOrder($workOrder);
        });
    }

    /**
     * @return array{0: Tenant, 1: User}
     */
    private function factoryTenant(string $domain = 'demo.com', string $subdomain = 'demo'): array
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
        $role->syncPermissions(Permission::all());

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'is_super_admin' => false,
        ]);
        $user->assignRole($role);

        return [$tenant, $user];
    }

    /**
     * @return array{0: Product, 1: RawMaterial}
     */
    private function seedManufacturingMaster(float $woodQty = 50): array
    {
        $wood = RawMaterial::create([
            'name' => 'خشب',
            'quantity_available' => $woodQty,
            'unit' => 'm3',
            'min_quantity' => 1,
            'unit_cost' => 40,
        ]);
        $product = Product::create([
            'name' => 'طاولة',
            'sku' => 'TBL-001',
            'quantity_on_hand' => 0,
            'unit_price' => 850,
            'unit_cost' => 320,
        ]);
        ProductMaterial::create([
            'product_id' => $product->id,
            'raw_material_id' => $wood->id,
            'quantity_required' => 2,
        ]);
        Warehouse::create(['name' => 'رئيسي', 'code' => 'MAIN', 'is_default' => true]);
        WorkCenter::create(['name' => 'تجميع', 'code' => 'ASM', 'type' => 'assembly', 'sort_order' => 1, 'is_active' => true]);
        WorkCenter::create(['name' => 'تشطيب', 'code' => 'FIN', 'type' => 'finishing', 'sort_order' => 2, 'is_active' => true]);
        WorkCenter::create(['name' => 'تغليف', 'code' => 'PKG', 'type' => 'packaging', 'sort_order' => 3, 'is_active' => true]);

        return [$product, $wood];
    }
}
