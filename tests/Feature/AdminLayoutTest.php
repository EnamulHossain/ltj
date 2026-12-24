<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string}>
     */
    public static function adminPages(): array
    {
        return collect([
            'dashboard', 'products', 'categories', 'brands', 'sizes', 'bargains', 'supply', 'intelligence',
            'pipeline', 'royalties', 'experience-legacy', 'designs', 'humanity', 'roles', 'users', 'audit-logs',
        ])->mapWithKeys(fn (string $page): array => [$page => ['/admin/'.$page]])->all();
    }

    private function superAdmin(): User
    {
        $this->seed(RbacSeeder::class);
        $admin = User::factory()->create(['role' => 'super_admin', 'status' => 'active']);
        $admin->syncRoles([Role::findByName('super_admin')]);

        return $admin;
    }

    #[DataProvider('adminPages')]
    public function test_admin_page_renders_with_tailadmin_layout(string $url): void
    {
        $response = $this->actingAs($this->superAdmin())->get($url);

        $response->assertOk();
        $response->assertSee('id="sidebar"', false);
        $response->assertSee('menu-item', false);
        $response->assertDontSee('bg-slate-', false);
        $response->assertDontSee('[#C8A96E]', false);
    }

    public function test_role_edit_page_renders(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->get('/admin/roles/'.Role::findByName('super_admin')->id.'/edit')
            ->assertOk()
            ->assertDontSee('bg-slate-', false);
    }

    public function test_login_and_forbidden_pages_use_the_new_design(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('bg-brand-500', false);

        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get('/admin/dashboard')
            ->assertForbidden()
            ->assertSee('Access Denied');
    }
}
