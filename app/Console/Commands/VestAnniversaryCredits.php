<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Modules\Commerce\Models\Order;
use App\Modules\LoyaltyPoints\Models\WalletTransaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class VestAnniversaryCredits extends Command
{
    protected $signature = 'ltj:vest-anniversary-credits';

    protected $description = 'Vest matured LTJ 365 anniversary credits and update qualifying membership tiers.';

    public function handle(): int
    {
        $vestedCount = 0;

        $matured = WalletTransaction::where('wallet_type', 'ltj_365_credit')
            ->where('type', 'credit')
            ->where('vesting_status', 'unvested')
            ->whereNotNull('vests_at')
            ->where('vests_at', '<=', now())
            ->get();

        foreach ($matured as $tx) {
            DB::transaction(function () use ($tx, &$vestedCount): void {
                $tx->update(['vesting_status' => 'vested']);
                $tx->user?->increment('anniversary_credit_balance', (float) $tx->amount);
                $vestedCount++;
            });
        }

        // Upgrade tiers based on distinct paid order months (Silver: 3, Gold: 6, Platinum: 12)
        $tierUpgrades = 0;
        User::whereIn('role', ['customer', 'creator'])->chunk(100, function ($users) use (&$tierUpgrades): void {
            foreach ($users as $user) {
                $months = Order::where('user_id', $user->id)
                    ->where('payment_status', 'paid')
                    ->selectRaw("COUNT(DISTINCT DATE_FORMAT(created_at, '%Y-%m')) as cnt")
                    ->value('cnt');

                $targetTier = match (true) {
                    $months >= 12 => 'platinum',
                    $months >= 6 => 'gold',
                    $months >= 3 => 'silver',
                    default => null,
                };

                if ($targetTier && ! in_array($user->membership_tier, ['legacy', $targetTier], true)) {
                    $user->update(['membership_tier' => $targetTier]);
                    $tierUpgrades++;
                }
            }
        });

        $this->info("Vested {$vestedCount} credit(s) and updated {$tierUpgrades} membership tier(s).");

        return self::SUCCESS;
    }
}
