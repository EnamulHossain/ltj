<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\Product;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function createStaffUser(string|array $roles, string $status = 'active'): User
    {
        $roleList = (array) $roles;
        $user = User::factory()->create([
            'role' => $roleList[0],
            'status' => $status,
            'password' => Hash::make('password'),
        ]);
        $user->syncRoles($roleList);

        return $user;
    }

    public function test_unauthenticated_and_customer_requests_are_blocked(): void
    {
        $this->get('/admin/roles')->assertRedirect('/admin/login');
        $this->getJson('/admin/roles')->assertStatus(401);

        $customer = $this->createStaffUser('customer');
        $this->actingAs($customer)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/roles')->assertStatus(403);
    }

    public function test_role_matrix_allows_permitted_routes_and_blocks_others(): void
    {
        $humanity = $this->createStaffUser('humanity_manager');
        $this->actingAs($humanity)->get('/admin/humanity')->assertStatus(200);
        $this->actingAs($humanity)->get('/admin/humanity/export')->assertStatus(200);
        $this->actingAs($humanity)->get('/admin/products')->assertStatus(403);
        $this->actingAs($humanity)->get('/admin/brands')->assertStatus(403);
        $this->actingAs($humanity)->get('/admin/sizes')->assertStatus(403);
        $this->actingAs($humanity)->post('/admin/products', [])->assertStatus(403);
        $this->actingAs($humanity)->get('/admin/roles')->assertStatus(403);

        $auditor = $this->createStaffUser('auditor');
        $this->actingAs($auditor)->get('/admin/audit-logs')->assertStatus(200);
        $this->actingAs($auditor)->get('/admin/products')->assertStatus(200);
        $this->actingAs($auditor)->get('/admin/brands')->assertStatus(200);
        $this->actingAs($auditor)->get('/admin/sizes')->assertStatus(200);
        $this->actingAs($auditor)->post('/admin/products', [])->assertStatus(403);
        $this->actingAs($auditor)->post('/admin/brands', [])->assertStatus(403);
        $this->actingAs($auditor)->post('/admin/sizes', [])->assertStatus(403);
        $this->actingAs($auditor)->post('/admin/roles', [])->assertStatus(403);

        $merchandiser = $this->createStaffUser('merchandiser');
        $this->actingAs($merchandiser)->get('/admin/brands')->assertStatus(200);
        $this->actingAs($merchandiser)->post('/admin/brands', [
            'name' => 'Maison Test',
            'status' => 'active',
        ])->assertRedirect('/admin/brands');
        $this->actingAs($merchandiser)->post('/admin/sizes', [
            'name' => 'XXL',
            'sort_order' => 6,
            'status' => 'active',
        ])->assertRedirect('/admin/sizes');

        $superAdmin = $this->createStaffUser('super_admin');
        $this->actingAs($superAdmin)->get('/admin/roles')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/admin/users')->assertStatus(200);
        $this->actingAs($superAdmin)->getJson('/admin/me')
            ->assertStatus(200)
            ->assertJsonPath('email', $superAdmin->email);
    }

    public function test_direct_write_requests_are_blocked_without_create_or_delete_permission(): void
    {
        $collection = Collection::create([
            'name' => 'Drop Test',
            'slug' => 'drop-test',
            'type' => 'every_45',
            'status' => 'active',
        ]);

        $product = Product::create([
            'collection_id' => $collection->id,
            'sku' => 'LTJ-TEST-001',
            'name' => 'Test Jacket',
            'slug' => 'test-jacket',
            'tier' => 'fast',
            'base_price' => 150,
            'stock_qty' => 10,
            'status' => 'active',
        ]);

        $support = $this->createStaffUser('support');
        $this->actingAs($support)->get('/admin/products')->assertStatus(200);
        $this->actingAs($support)->post('/admin/products', [
            'sku' => 'LTJ-TEST-002',
            'name' => 'Unauthorized Item',
            'tier' => 'fast',
            'base_price' => 100,
            'stock_qty' => 5,
        ])->assertStatus(403);
        $this->actingAs($support)->delete("/admin/products/{$product->id}")->assertStatus(403);

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_permission_revocation_takes_effect_immediately_on_next_request(): void
    {
        $superAdmin = $this->createStaffUser('super_admin');

        $role = Role::create([
            'name' => 'catalog_viewer',
            'guard_name' => 'web',
            'is_system' => false,
        ]);
        $role->syncPermissions(['admin.access', 'products.view']);

        $staff = $this->createStaffUser('catalog_viewer');
        $this->actingAs($staff)->get('/admin/products')->assertStatus(200);

        $this->actingAs($superAdmin)->put("/admin/roles/{$role->id}", [
            'name' => 'catalog_viewer',
            'description' => 'Revoked products view',
            'permissions' => ['admin.access'],
        ])->assertRedirect("/admin/roles/{$role->id}/edit");

        $this->actingAs($staff)->get('/admin/products')->assertStatus(403);
    }

    public function test_user_cannot_escalate_own_access_or_grant_unheld_permissions(): void
    {
        $subAdminRole = Role::create([
            'name' => 'delegated_role_admin',
            'guard_name' => 'web',
            'is_system' => false,
        ]);
        $subAdminRole->syncPermissions([
            'admin.access',
            'roles.view',
            'roles.create',
            'roles.update',
            'users.view',
            'users.assign_role',
        ]);

        $subAdmin = $this->createStaffUser('delegated_role_admin');
        $otherUser = $this->createStaffUser('support');

        // Cannot modify own roles
        $this->actingAs($subAdmin)->put("/admin/users/{$subAdmin->id}/roles", [
            'roles' => ['super_admin'],
        ])->assertStatus(403);

        // Cannot assign super_admin or higher role to another user
        $this->actingAs($subAdmin)->put("/admin/users/{$otherUser->id}/roles", [
            'roles' => ['super_admin'],
        ])->assertStatus(403);

        // Cannot create role with unheld permission
        $this->actingAs($subAdmin)->post('/admin/roles', [
            'name' => 'escalated_role',
            'permissions' => ['admin.access', 'royalties.update'],
        ])->assertStatus(403);

        // Cannot update existing role to add unheld permission
        $targetRole = Role::findByName('support', 'web');
        $this->actingAs($subAdmin)->put("/admin/roles/{$targetRole->id}", [
            'name' => 'support',
            'permissions' => ['admin.access', 'royalties.update'],
        ])->assertStatus(403);
    }

    public function test_system_roles_in_use_roles_and_last_super_admin_are_protected(): void
    {
        $superAdmin = $this->createStaffUser('super_admin');
        $systemRole = Role::findByName('super_admin', 'web');

        // System role cannot be deleted
        $this->actingAs($superAdmin)->deleteJson("/admin/roles/{$systemRole->id}")->assertStatus(422);
        $this->assertDatabaseHas('roles', ['id' => $systemRole->id]);

        // In-use custom role cannot be deleted until unassigned
        $customRole = Role::create(['name' => 'temp_role', 'guard_name' => 'web', 'is_system' => false]);
        $customRole->syncPermissions(['admin.access']);
        $staff = $this->createStaffUser('temp_role');

        $this->actingAs($superAdmin)->deleteJson("/admin/roles/{$customRole->id}")->assertStatus(422);
        $this->assertDatabaseHas('roles', ['id' => $customRole->id]);

        $this->actingAs($superAdmin)->put("/admin/users/{$staff->id}/roles", [
            'roles' => ['support'],
        ])->assertRedirect();

        $this->actingAs($superAdmin)->delete("/admin/roles/{$customRole->id}")->assertRedirect('/admin/roles');
        $this->assertDatabaseMissing('roles', ['id' => $customRole->id]);

        // Non-super-admin cannot modify or deactivate a super_admin
        $adminUser = $this->createStaffUser('admin');
        $this->actingAs($adminUser)->patchJson("/admin/users/{$superAdmin->id}/status", [
            'status' => 'inactive',
        ])->assertStatus(403);
        $this->actingAs($adminUser)->putJson("/admin/users/{$superAdmin->id}/roles", [
            'roles' => ['admin'],
        ])->assertStatus(403);
        $this->assertSame('active', $superAdmin->fresh()->status);

        // Once another active super_admin exists, the first can be deactivated or reassigned by a peer super_admin
        $secondSuperAdmin = $this->createStaffUser('super_admin');
        $this->actingAs($secondSuperAdmin)->patch("/admin/users/{$superAdmin->id}/status", [
            'status' => 'inactive',
        ])->assertRedirect();
        $this->assertSame('inactive', $superAdmin->fresh()->status);

        // Remaining active super_admin cannot be deactivated by the inactive one (or themselves)
        $this->actingAs($secondSuperAdmin)->patchJson("/admin/users/{$secondSuperAdmin->id}/status", [
            'status' => 'inactive',
        ])->assertStatus(403);
        $this->assertSame('active', $secondSuperAdmin->fresh()->status);
    }

    public function test_deactivated_staff_cannot_login_or_reuse_existing_session(): void
    {
        $superAdmin = $this->createStaffUser('super_admin');
        $staff = $this->createStaffUser('humanity_manager');

        // Active staff can sign in and access humanity tracker
        $this->post('/admin/login', [
            'email' => $staff->email,
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/humanity')->assertStatus(200);

        // Deactivate in DB and clear in-memory guard cache to simulate the next HTTP request
        $staff->update(['status' => 'inactive']);
        auth()->forgetGuards();

        // Existing authenticated session is immediately rejected and invalidated
        $this->get('/admin/humanity')->assertRedirect('/admin/login');
        $this->assertGuest();

        // Cannot sign back in while inactive
        $this->post('/admin/login', [
            'email' => $staff->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        // Also verify HTTP endpoint from superAdmin session logs audit entry
        $staff->update(['status' => 'active']);
        $this->actingAs($superAdmin)->patch("/admin/users/{$staff->id}/status", [
            'status' => 'inactive',
        ])->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'staff.status_updated',
            'auditable_id' => $staff->id,
        ]);
    }

    public function test_rbac_changes_are_recorded_in_audit_logs_and_viewable(): void
    {
        $superAdmin = $this->createStaffUser('super_admin');

        $this->actingAs($superAdmin)->post('/admin/roles', [
            'name' => 'drop_coordinator',
            'description' => 'Coordinates drops',
            'permissions' => ['admin.access', 'pipeline.view'],
        ])->assertRedirect();

        $role = Role::findByName('drop_coordinator', 'web');

        $this->actingAs($superAdmin)->post("/admin/roles/{$role->id}/copy")->assertRedirect();
        $this->actingAs($superAdmin)->post('/admin/users', [
            'name' => 'New Coordinator',
            'email' => 'coord@ltjfashion.com',
            'password' => 'password123',
            'roles' => ['drop_coordinator'],
        ])->assertRedirect('/admin/users');

        $this->assertTrue(AuditLog::where('action', 'role.created')->exists());
        $this->assertTrue(AuditLog::where('action', 'role.copied')->exists());
        $this->assertTrue(AuditLog::where('action', 'staff.created')->exists());

        $this->actingAs($superAdmin)->get('/admin/audit-logs')
            ->assertStatus(200)
            ->assertSee('role.created')
            ->assertSee('staff.created');
    }
}
