<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\Order;
use App\Modules\Commerce\Models\Product;
use App\Modules\CommercialEngines\Models\Auction;
use App\Modules\CommercialEngines\Models\BargainOffer;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\Exchange\Models\ExchangeListing;
use App\Modules\Humanity\Models\HumanityImpact;
use App\Modules\IdentityCRM\Models\UserMeasurement;
use App\Modules\LoyaltyPoints\Models\WalletTransaction;
use App\Modules\Passport\Models\ProductPassport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'admin.access',
            'products.manage',
            'collections.manage',
            'designs.review',
            'orders.manage',
            'humanity.manage',
            'auctions.manage',
            'finance.view',
            'studio.submit',
            'community.vote',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $roles = [
            'super_admin' => $permissions,
            'design_studio' => ['admin.access', 'designs.review', 'products.manage'],
            'merchandiser' => ['admin.access', 'products.manage', 'collections.manage', 'auctions.manage'],
            'manufacturer_tailor' => ['admin.access', 'orders.manage', 'designs.review'],
            'humanity_manager' => ['admin.access', 'humanity.manage'],
            'finance' => ['admin.access', 'finance.view', 'orders.manage'],
            'creator' => ['studio.submit', 'community.vote'],
            'customer' => ['studio.submit', 'community.vote'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@ltjfashion.com'],
            [
                'name' => 'LTJ Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'membership_tier' => 'legacy',
                'points_balance' => 25000,
                'anniversary_credit_balance' => 365.00,
                'phone' => '+1-310-555-0100',
                'country' => 'United States',
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['super_admin']);

        $creator = User::updateOrCreate(
            ['email' => 'creator@ltjfashion.com'],
            [
                'name' => 'Aria Vance',
                'password' => Hash::make('password'),
                'role' => 'creator',
                'membership_tier' => 'gold',
                'points_balance' => 4850,
                'anniversary_credit_balance' => 120.00,
                'phone' => '+1-212-555-0145',
                'country' => 'United States',
                'email_verified_at' => now(),
            ]
        );
        $creator->syncRoles(['creator']);

        UserMeasurement::updateOrCreate(
            ['user_id' => $creator->id],
            [
                'chest' => 92.5,
                'waist' => 70.0,
                'hips' => 96.0,
                'height' => 172.0,
                'fit_preference' => 'tailored',
                'style_preferences' => ['structured', 'avant-garde', 'monochrome', 'gold-hardware'],
            ]
        );

        $every45 = Collection::updateOrCreate(
            ['slug' => 'every-45-drop-01'],
            [
                'name' => 'Every 45 - Drop 01',
                'description' => 'Our signature 45-day rapid luxury drop celebrating global streetwear and community-voted silhouettes.',
                'type' => 'every_45',
                'launch_date' => now()->addDays(18),
                'is_early_bird_active' => true,
                'status' => 'active',
            ]
        );

        $prestige = Collection::updateOrCreate(
            ['slug' => 'ltj-prestige-legacy'],
            [
                'name' => 'LTJ Prestige Legacy',
                'description' => 'Numbered couture editions with RFID/NFC Digital Passports and heritage Italian craftsmanship.',
                'type' => 'prestige',
                'launch_date' => now()->subDays(10),
                'is_early_bird_active' => false,
                'status' => 'active',
            ]
        );

        $productsData = [
            [
                'collection_id' => $every45->id,
                'sku' => 'LTJ-FAST-001',
                'name' => 'Democracy Architectural Bomber',
                'slug' => 'democracy-architectural-bomber',
                'description' => 'Satin-weave cropped bomber engineered for modular sleeve and back-panel customization.',
                'tier' => 'fast',
                'base_price' => 240.00,
                'min_bargain_price' => 195.00,
                'auto_accept_bargain_price' => 220.00,
                'is_customizable' => true,
                'stock_qty' => 180,
                'brand_locked_config' => [
                    'silhouette' => 'LTJ Boxy Cropped Bomber',
                    'collar_embroidery' => 'LTJ FAST Crown Emblem',
                    'lining_seal' => 'Authenticated Jacquard Monogram',
                    'hardware_alloy' => 'Brushed Champagne Gold',
                ],
                'customizable_zones_config' => [
                    ['zone' => 'sleeve_patch', 'label' => 'Left Sleeve Patch', 'options' => ['Geometric Sun', 'Global Unity', 'Minimal Bar', 'None']],
                    ['zone' => 'back_panel', 'label' => 'Back Artwork Panel', 'options' => ['Gold Foil Crest', 'Democracy Manifesto', 'Abstract Echo', 'Solid']],
                    ['zone' => 'zipper_pull', 'label' => 'Zipper Pull Finish', 'options' => ['Obsidian', 'Rose Gold', 'Champagne Gold']],
                    ['zone' => 'colorway', 'label' => 'Shell Palette', 'options' => ['#111111', '#1E293B', '#4A1D1F', '#E7DFD5']],
                ],
            ],
            [
                'collection_id' => $every45->id,
                'sku' => 'LTJ-FAST-002',
                'name' => 'FAST Horizon Utility Trench',
                'slug' => 'fast-horizon-utility-trench',
                'description' => 'Water-repellent belted trench balancing crisp tailoring with community-designed storm flaps.',
                'tier' => 'fast',
                'base_price' => 310.00,
                'min_bargain_price' => 255.00,
                'auto_accept_bargain_price' => 285.00,
                'is_customizable' => true,
                'stock_qty' => 120,
                'brand_locked_config' => [
                    'silhouette' => 'Double-Breasted Extended Trench',
                    'belt_buckle' => 'Engraved LTJ Signet',
                    'seam_taping' => 'Signature Ivory Contrast',
                ],
                'customizable_zones_config' => [
                    ['zone' => 'lapel_trim', 'label' => 'Lapel Piping', 'options' => ['Tone-on-Tone', 'Champagne Gold', 'Crimson Thread']],
                    ['zone' => 'belt_monogram', 'label' => 'Belt Tip Monogram', 'options' => ['3-Letter Initials', 'None']],
                    ['zone' => 'colorway', 'label' => 'Gabardine Tone', 'options' => ['#2C2A29', '#C9B79C', '#1F2A30']],
                ],
            ],
            [
                'collection_id' => $every45->id,
                'sku' => 'LTJ-FAST-003',
                'name' => 'Unity Sculpted Hoodie',
                'slug' => 'unity-sculpted-hoodie',
                'description' => '520gsm organic cotton fleece with drop-shoulder volume and lock-stitched heritage branding.',
                'tier' => 'fast',
                'base_price' => 145.00,
                'min_bargain_price' => 118.00,
                'auto_accept_bargain_price' => 132.00,
                'is_customizable' => true,
                'stock_qty' => 340,
                'brand_locked_config' => [
                    'fabric' => '520gsm Organic Loopback Cotton',
                    'chest_seal' => 'Tonal LTJ Raised Silicone',
                    'hood_architecture' => 'Double-Lined No-Drawstring',
                ],
                'customizable_zones_config' => [
                    ['zone' => 'back_print', 'label' => 'Back Statement Print', 'options' => ['The Fashion Democracy', '45-Day Edition Stamp', 'Blank']],
                    ['zone' => 'cuff_stitch', 'label' => 'Cuff Accent Stitch', 'options' => ['Gold', 'Ivory', 'Obsidian']],
                    ['zone' => 'colorway', 'label' => 'Fleece Color', 'options' => ['#0D0D0D', '#F5F0E6', '#3A3A3A', '#5C4033']],
                ],
            ],
            [
                'collection_id' => $every45->id,
                'sku' => 'LTJ-FAST-004',
                'name' => 'Citizen Pleated Wide Trouser',
                'slug' => 'citizen-pleated-wide-trouser',
                'description' => 'Fluid wool-blend trousers built for everyday movement and effortless high-low styling.',
                'tier' => 'fast',
                'base_price' => 190.00,
                'min_bargain_price' => 155.00,
                'auto_accept_bargain_price' => 175.00,
                'is_customizable' => false,
                'stock_qty' => 210,
                'brand_locked_config' => [
                    'silhouette' => 'High-Waist Double Pleat',
                    'waistband' => 'Extended Tab with LTJ Bar',
                    'hem_finish' => '4cm Blind Tailored Cuff',
                ],
                'customizable_zones_config' => [],
            ],
            [
                'collection_id' => $prestige->id,
                'sku' => 'LTJ-PRES-001',
                'name' => 'Sovereign Velvet Couture Blazer',
                'slug' => 'sovereign-velvet-couture-blazer',
                'description' => 'Hand-finished silk-velvet evening blazer featuring serialized gold bullion lapels and NFC passport.',
                'tier' => 'prestige',
                'base_price' => 1280.00,
                'min_bargain_price' => 1080.00,
                'auto_accept_bargain_price' => 1190.00,
                'is_customizable' => true,
                'stock_qty' => 25,
                'brand_locked_config' => [
                    'atelier' => 'Milan Heritage House',
                    'lapel_crest' => 'Serialized 24k-Plated LTJ Brooch',
                    'passport' => 'Embedded RFID/NFC Digital Certificate',
                    'interior_label' => 'Numbered Edition Plate (1 of 25)',
                ],
                'customizable_zones_config' => [
                    ['zone' => 'inner_lining', 'label' => 'Silk Lining Artwork', 'options' => ['Royal Gold Damask', 'Midnight Starlight', 'Obsidian Satin']],
                    ['zone' => 'pocket_square', 'label' => 'Integrated Silk Square', 'options' => ['Ivory Edge', 'Gold Foil', 'Emerald']],
                    ['zone' => 'monogram', 'label' => 'Interior Label Engraving', 'options' => ['Custom Name / Date', 'Edition Number Only']],
                ],
            ],
            [
                'collection_id' => $prestige->id,
                'sku' => 'LTJ-PRES-002',
                'name' => 'Legacy Crystal-Drape Gown',
                'slug' => 'legacy-crystal-drape-gown',
                'description' => 'Floor-sweeping bias-cut silk charmeuse gown accented with hand-set crystal epaulettes.',
                'tier' => 'prestige',
                'base_price' => 2450.00,
                'min_bargain_price' => 2100.00,
                'auto_accept_bargain_price' => 2300.00,
                'is_customizable' => false,
                'stock_qty' => 10,
                'brand_locked_config' => [
                    'fabric' => '100% Como Silk Charmeuse',
                    'embellishment' => 'Hand-Set Swarovski Epaulettes',
                    'passport' => 'Embedded RFID/NFC Digital Certificate',
                    'packaging' => 'LTJ Archive Trunk Included',
                ],
                'customizable_zones_config' => [],
            ],
        ];

        $products = [];
        foreach ($productsData as $data) {
            $products[$data['sku']] = Product::updateOrCreate(
                ['sku' => $data['sku']],
                $data
            );
        }

        CommunityDesign::updateOrCreate(
            ['design_code' => 'LTJ-CD-00001'],
            [
                'user_id' => $creator->id,
                'base_product_id' => $products['LTJ-FAST-001']->id,
                'title' => 'Solaris Democracy Bomber',
                'customization_payload' => [
                    'sleeve_patch' => 'Geometric Sun',
                    'back_panel' => 'Gold Foil Crest',
                    'zipper_pull' => 'Champagne Gold',
                    'colorway' => '#111111',
                ],
                'status' => 'pending_review',
                'votes_count' => 342,
                'studio_notes' => 'Strong community momentum in Drop 01 voting queue.',
            ]
        );

        CommunityDesign::updateOrCreate(
            ['design_code' => 'LTJ-CD-00002'],
            [
                'user_id' => $creator->id,
                'base_product_id' => $products['LTJ-FAST-003']->id,
                'title' => 'Ivory Anthem Hoodie',
                'customization_payload' => [
                    'back_print' => 'The Fashion Democracy',
                    'cuff_stitch' => 'Gold',
                    'colorway' => '#F5F0E6',
                ],
                'status' => 'approved',
                'votes_count' => 819,
                'studio_notes' => 'Approved for Every 45 - Drop 02 micro-production run.',
            ]
        );

        $order = Order::updateOrCreate(
            ['order_number' => 'LTJ-ORD-20260001'],
            [
                'user_id' => $creator->id,
                'order_type' => 'standard',
                'subtotal' => 240.00,
                'points_redeemed' => 200,
                'total_amount' => 238.00,
                'payment_status' => 'paid',
                'fulfillment_status' => 'shipped',
                'humanity_contribution_id' => 'LTJ-HUM-000101',
            ]
        );

        HumanityImpact::updateOrCreate(
            ['contribution_code' => 'LTJ-HUM-000101'],
            [
                'order_id' => $order->id,
                'user_id' => $creator->id,
                'donated_item_category' => 'Insulated Winter Outerwear',
                'territory' => 'East Africa',
                'partner_name' => 'Global Warmth Collective',
                'status' => 'verified',
                'verified_at' => now()->subDays(2),
            ]
        );

        HumanityImpact::updateOrCreate(
            ['contribution_code' => 'LTJ-HUM-000102'],
            [
                'order_id' => null,
                'user_id' => $creator->id,
                'donated_item_category' => 'Youth School Uniform Kit',
                'territory' => 'Southeast Asia',
                'partner_name' => 'Future Threads Foundation',
                'status' => 'distributed',
                'verified_at' => null,
            ]
        );

        WalletTransaction::firstOrCreate(
            ['user_id' => $creator->id, 'reason' => 'Welcome Creator Bonus'],
            [
                'wallet_type' => 'ltj_points',
                'type' => 'credit',
                'amount' => 5000,
                'reference_type' => 'system',
                'reference_id' => 1,
            ]
        );

        WalletTransaction::firstOrCreate(
            ['user_id' => $creator->id, 'reason' => 'Order LTJ-ORD-20260001 Redemption'],
            [
                'wallet_type' => 'ltj_points',
                'type' => 'debit',
                'amount' => 200,
                'reference_type' => Order::class,
                'reference_id' => $order->id,
            ]
        );

        WalletTransaction::firstOrCreate(
            ['user_id' => $creator->id, 'reason' => 'LTJ 365 Annual Tier Credit'],
            [
                'wallet_type' => 'ltj_365_credit',
                'type' => 'credit',
                'amount' => 120.00,
                'reference_type' => 'membership',
                'reference_id' => 1,
            ]
        );

        BargainOffer::firstOrCreate(
            ['product_id' => $products['LTJ-FAST-002']->id, 'user_id' => $creator->id],
            [
                'offered_price' => 265.00,
                'counter_price' => 280.00,
                'status' => 'countered',
                'expires_at' => now()->addHours(48),
            ]
        );

        Auction::firstOrCreate(
            ['product_id' => $products['LTJ-PRES-002']->id, 'title' => 'Archive Runway #01 — Legacy Crystal-Drape Gown'],
            [
                'starting_bid' => 2450.00,
                'reserve_price' => 3000.00,
                'current_bid' => 2850.00,
                'starts_at' => now()->subDays(1),
                'ends_at' => now()->addDays(5),
                'status' => 'active',
            ]
        );

        ExchangeListing::firstOrCreate(
            ['seller_id' => $creator->id, 'product_id' => $products['LTJ-FAST-001']->id],
            [
                'listing_type' => 'resale',
                'asking_price' => 185.00,
                'condition_grade' => 'mint',
                'description' => 'Worn once for runway preview. Complete with original LTJ dust bag.',
                'status' => 'active',
            ]
        );

        ProductPassport::updateOrCreate(
            ['qr_code' => 'LTJ-PASS-PRES-001-0001'],
            [
                'product_id' => $products['LTJ-PRES-001']->id,
                'order_id' => $order->id,
                'rfid_uid' => 'RFID-04A8F19C2B',
                'nfc_token' => 'NFC-LTJ-9F8E7D6C5B4A',
                'origin_country' => 'Italy',
                'designer_id' => $creator->id,
                'is_authentic' => true,
            ]
        );

        $this->call(CategorySeeder::class);
    }
}
