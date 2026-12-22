<?php

namespace Database\Seeders;

use App\Modules\Humanity\Models\HumanityDonationRule;
use App\Modules\Humanity\Models\HumanityFundLedger;
use App\Modules\Humanity\Models\HumanityImpact;
use App\Modules\Humanity\Models\HumanityPartner;
use App\Modules\Humanity\Models\HumanityTerritory;
use Illuminate\Database\Seeder;

class HumanityGovernanceSeeder extends Seeder
{
    public function run(): void
    {
        $territories = [
            ['name' => 'Kenya', 'region' => 'East Africa', 'partner' => 'Kenya Essential Footwear Network'],
            ['name' => 'Tanzania', 'region' => 'East Africa', 'partner' => 'Tanzania Community Apparel Trust'],
            ['name' => 'Uganda', 'region' => 'East Africa', 'partner' => 'Uganda Youth Threads Initiative'],
            ['name' => 'Bangladesh', 'region' => 'South Asia', 'partner' => 'Bengal Dignity Relief Collective'],
            ['name' => 'Ethiopia', 'region' => 'East Africa', 'partner' => 'Addis Warmth & School Aid'],
            ['name' => 'Ghana', 'region' => 'West Africa', 'partner' => 'Accra Local Loom Foundation'],
        ];

        foreach ($territories as $item) {
            $territory = HumanityTerritory::firstOrCreate(
                ['name' => $item['name']],
                ['region' => $item['region'], 'is_active' => true]
            );

            HumanityPartner::firstOrCreate(
                ['territory_id' => $territory->id, 'name' => $item['partner']],
                ['partner_type' => 'verified_ngo', 'is_verified' => true]
            );
        }

        $rules = [
            ['purchased_category' => 'Shoes', 'donated_item_category' => 'One pair of essential shoes', 'estimated_cost_min' => 4.00, 'estimated_cost_max' => 7.00],
            ['purchased_category' => 'T-shirt', 'donated_item_category' => 'One essential T-shirt', 'estimated_cost_min' => 2.00, 'estimated_cost_max' => 3.00],
            ['purchased_category' => 'Shirt', 'donated_item_category' => 'One essential shirt', 'estimated_cost_min' => 3.00, 'estimated_cost_max' => 5.00],
            ['purchased_category' => 'Dress', 'donated_item_category' => 'One essential dress', 'estimated_cost_min' => 4.00, 'estimated_cost_max' => 6.00],
            ['purchased_category' => 'Complete clothing set', 'donated_item_category' => 'One essential clothing set', 'estimated_cost_min' => 6.00, 'estimated_cost_max' => 10.00],
            ['purchased_category' => 'Winter jacket', 'donated_item_category' => 'One appropriate warm garment', 'estimated_cost_min' => 7.00, 'estimated_cost_max' => 12.00],
            ['purchased_category' => 'School bag', 'donated_item_category' => 'One school bag for a child', 'estimated_cost_min' => 3.00, 'estimated_cost_max' => 5.00],
            ['purchased_category' => 'Handbag', 'donated_item_category' => 'One practical bag for a beneficiary', 'estimated_cost_min' => 3.00, 'estimated_cost_max' => 5.00],
            ['purchased_category' => 'PRESTIGE product', 'donated_item_category' => 'Enhanced essential contribution bundle', 'estimated_cost_min' => 10.00, 'estimated_cost_max' => 25.00],
        ];

        foreach ($rules as $rule) {
            HumanityDonationRule::updateOrCreate(
                ['purchased_category' => $rule['purchased_category']],
                $rule
            );
        }

        $firstImpact = HumanityImpact::first();
        if ($firstImpact && HumanityFundLedger::count() === 0) {
            HumanityFundLedger::create([
                'humanity_impact_id' => $firstImpact->id,
                'entry_type' => 'allocation',
                'amount' => 5.00,
                'notes' => 'Ring-fenced B1G1 allocation for '.$firstImpact->contribution_code,
            ]);
            HumanityFundLedger::create([
                'humanity_impact_id' => $firstImpact->id,
                'entry_type' => 'procurement',
                'amount' => 4.50,
                'notes' => 'Local procurement via verified partner',
            ]);
        }
    }
}
