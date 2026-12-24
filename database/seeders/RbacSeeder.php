<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    /**
     * Seed granular module.action permissions and LTJ system/staff roles.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissionDefinitions = [
            // Core Admin
            'admin.access' => ['admin', 'Access the Admin Command Center and Dashboard'],

            // Products & Categories
            'products.view' => ['products', 'View product catalog and collections'],
            'products.create' => ['products', 'Create new products'],
            'products.update' => ['products', 'Update existing products'],
            'products.delete' => ['products', 'Delete products'],

            'categories.view' => ['categories', 'View categories and subcategories'],
            'categories.create' => ['categories', 'Create categories and subcategories'],
            'categories.update' => ['categories', 'Update category status and details'],
            'categories.delete' => ['categories', 'Delete categories and subcategories'],

            'brands.view' => ['brands', 'View product brands'],
            'brands.create' => ['brands', 'Create product brands'],
            'brands.update' => ['brands', 'Edit brands and toggle brand status'],
            'brands.delete' => ['brands', 'Delete product brands'],

            'sizes.view' => ['sizes', 'View garment sizes'],
            'sizes.create' => ['sizes', 'Create garment sizes'],
            'sizes.update' => ['sizes', 'Toggle garment size status'],
            'sizes.delete' => ['sizes', 'Delete garment sizes'],

            // Commercial Engines & Orders
            'bargains.view' => ['bargains', 'View bargain offers queue'],
            'bargains.update' => ['bargains', 'Counter, accept, or reject bargain offers'],

            'orders.view' => ['orders', 'View customer orders and delivery statuses'],
            'orders.update' => ['orders', 'Update order fulfillment and delivery'],

            // Community Designs & Creators
            'designs.view' => ['designs', 'View community design submissions'],
            'designs.approve' => ['designs', 'Approve, reject, or move designs to production'],

            // Humanity Tracker
            'humanity.view' => ['humanity', 'View Buy One, Give One impacts and fund ledger'],
            'humanity.update' => ['humanity', 'Update humanitarian impact fulfillment stages'],
            'humanity.export' => ['humanity', 'Export Humanity Tracker audit CSV'],

            // Operations, Supply, Intelligence, Pipeline, Royalties, Experience & Legacy
            'supply.view' => ['supply', 'View factories and Central Material Bank'],
            'supply.create' => ['supply', 'Register factories and materials'],
            'supply.update' => ['supply', 'Update material stock levels'],
            'supply.delete' => ['supply', 'Remove factories and materials'],

            'intelligence.view' => ['intelligence', 'View 15-day sprint and RFID fitting analytics'],

            'pipeline.view' => ['pipeline', 'View Every 45 9-stage manufacturing pipeline'],
            'pipeline.update' => ['pipeline', 'Initialize and update pipeline stages'],

            'royalties.view' => ['royalties', 'View creator royalty agreements'],
            'royalties.create' => ['royalties', 'Create creator royalty agreements'],
            'royalties.update' => ['royalties', 'Update royalty rates and contract statuses'],

            'experience.view' => ['experience', 'View physical outlets and Legacy IP clearances'],
            'experience.create' => ['experience', 'Add physical outlets and IP clearances'],
            'experience.update' => ['experience', 'Update Legacy IP clearance statuses'],
            'experience.delete' => ['experience', 'Delete physical outlets and IP clearances'],

            // RBAC, Staff Users & Audit
            'roles.view' => ['roles', 'View roles and permission matrix'],
            'roles.create' => ['roles', 'Create and copy admin roles'],
            'roles.update' => ['roles', 'Edit roles and assign permissions'],
            'roles.delete' => ['roles', 'Delete custom non-system roles'],

            'users.view' => ['users', 'View staff and member accounts'],
            'users.create' => ['users', 'Create staff accounts'],
            'users.update' => ['users', 'Activate or deactivate staff accounts'],
            'users.assign_role' => ['users', 'Assign roles to users'],

            'audit.view' => ['audit', 'View RBAC and system audit logs'],

            // Storefront Member Capabilities
            'studio.submit' => ['storefront', 'Submit custom designs in Design Studio'],
            'community.vote' => ['storefront', 'Vote on community designs and Parliament polls'],
        ];

        $allPermissionNames = array_keys($permissionDefinitions);

        foreach ($permissionDefinitions as $name => [$module, $description]) {
            Permission::updateOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['module' => $module, 'description' => $description],
            );
        }

        $roleDefinitions = [
            'super_admin' => [
                'description' => 'Full platform access including roles, permissions, and staff governance.',
                'is_system' => true,
                'permissions' => $allPermissionNames,
            ],
            'admin' => [
                'description' => 'Staff management, operational oversight, and general admin settings.',
                'is_system' => false,
                'permissions' => [
                    'admin.access',
                    'products.view', 'categories.view', 'brands.view', 'sizes.view', 'bargains.view', 'orders.view',
                    'designs.view', 'humanity.view', 'supply.view', 'intelligence.view',
                    'pipeline.view', 'royalties.view', 'experience.view',
                    'roles.view', 'users.view', 'users.create', 'users.update', 'users.assign_role', 'audit.view',
                ],
            ],
            'design_studio' => [
                'description' => 'Review community designs and manage customizable studio catalog items.',
                'is_system' => false,
                'permissions' => [
                    'admin.access', 'designs.view', 'designs.approve',
                    'products.view', 'products.create', 'products.update',
                    'categories.view', 'brands.view', 'sizes.view', 'pipeline.view',
                ],
            ],
            'merchandiser' => [
                'description' => 'Manage FAST/PRESTIGE catalog, categories, bargains, and collections.',
                'is_system' => false,
                'permissions' => [
                    'admin.access',
                    'products.view', 'products.create', 'products.update', 'products.delete',
                    'categories.view', 'categories.create', 'categories.update', 'categories.delete',
                    'brands.view', 'brands.create', 'brands.update', 'brands.delete',
                    'sizes.view', 'sizes.create', 'sizes.update', 'sizes.delete',
                    'bargains.view', 'bargains.update', 'intelligence.view', 'pipeline.view', 'experience.view',
                ],
            ],
            'manufacturer_tailor' => [
                'description' => 'Manage factories, Central Material Bank, Every 45 pipeline, and fulfillment.',
                'is_system' => false,
                'permissions' => [
                    'admin.access', 'designs.view',
                    'supply.view', 'supply.create', 'supply.update', 'supply.delete',
                    'pipeline.view', 'pipeline.update', 'orders.view', 'orders.update',
                ],
            ],
            'humanity_manager' => [
                'description' => 'Manage Buy One, Give One verification, partners, and audit exports.',
                'is_system' => false,
                'permissions' => [
                    'admin.access', 'humanity.view', 'humanity.update', 'humanity.export',
                ],
            ],
            'finance' => [
                'description' => 'Oversight of royalties, bargains, humanity fund exports, and audit trails.',
                'is_system' => false,
                'permissions' => [
                    'admin.access', 'products.view', 'bargains.view', 'orders.view', 'designs.view',
                    'humanity.view', 'humanity.export', 'royalties.view', 'royalties.create', 'royalties.update',
                    'intelligence.view', 'audit.view',
                ],
            ],
            'support' => [
                'description' => 'Read-only access to catalog, orders, humanity impacts, and member accounts.',
                'is_system' => false,
                'permissions' => [
                    'admin.access', 'products.view', 'categories.view', 'brands.view', 'sizes.view', 'bargains.view',
                    'orders.view', 'humanity.view', 'users.view',
                ],
            ],
            'auditor' => [
                'description' => 'Read-only compliance access across operations, exports, and audit logs.',
                'is_system' => false,
                'permissions' => [
                    'admin.access', 'products.view', 'categories.view', 'brands.view', 'sizes.view', 'bargains.view', 'orders.view',
                    'designs.view', 'humanity.view', 'humanity.export', 'supply.view', 'intelligence.view',
                    'pipeline.view', 'royalties.view', 'experience.view', 'roles.view', 'users.view', 'audit.view',
                ],
            ],
            'creator' => [
                'description' => 'Storefront creator account for Design Studio and Community voting.',
                'is_system' => true,
                'permissions' => ['studio.submit', 'community.vote'],
            ],
            'customer' => [
                'description' => 'Default storefront citizen account.',
                'is_system' => true,
                'permissions' => ['studio.submit', 'community.vote'],
            ],
        ];

        foreach ($roleDefinitions as $roleName => $config) {
            $role = Role::updateOrCreate(
                ['name' => $roleName, 'guard_name' => 'web'],
                [
                    'description' => $config['description'],
                    'is_system' => $config['is_system'],
                ],
            );

            $role->syncPermissions($config['permissions']);
        }

        // Remove superseded coarse permissions so the Role Editor matrix stays clean.
        Permission::where('guard_name', 'web')
            ->whereNotIn('name', $allPermissionNames)
            ->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
