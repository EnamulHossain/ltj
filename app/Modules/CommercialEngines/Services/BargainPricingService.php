<?php

namespace App\Modules\CommercialEngines\Services;

use App\Modules\Commerce\Models\Product;
use InvalidArgumentException;

class BargainPricingService
{
    public const MAX_DISCOUNT_PERCENT = 10.0;

    /**
     * Compute the minimum allowed bargain price (never exceeding a 10% discount off base_price).
     */
    public function maxDiscountFloor(Product $product): float
    {
        $base = (float) $product->base_price;
        $tenPercentFloor = round($base * (1 - self::MAX_DISCOUNT_PERCENT / 100), 2);
        $configuredFloor = $product->min_bargain_price !== null ? (float) $product->min_bargain_price : 0.0;

        if ($configuredFloor > $tenPercentFloor && $configuredFloor < $base) {
            return round($configuredFloor, 2);
        }

        return $tenPercentFloor;
    }

    /**
     * Generate 3 distinct random offer prices strictly within [maxDiscountFloor, base_price - 0.01].
     *
     * @return list<float>
     */
    public function generateThreeRandomPrices(Product $product): array
    {
        $base = (float) $product->base_price;
        $floor = $this->maxDiscountFloor($product);

        if ($base <= 0.01 || $floor >= $base) {
            return [];
        }

        $minCents = (int) round($floor * 100);
        $maxCents = (int) round($base * 100) - 1;
        $totalSpan = $maxCents - $minCents;

        if ($totalSpan < 2) {
            return [$floor];
        }

        $wholeFloor = (int) ceil($floor);
        $wholeMax = (int) floor($base - 0.01);

        if ($base >= 30 && ($wholeMax - $wholeFloor) >= 2) {
            $step = ($wholeMax - $wholeFloor) / 3;
            $picked = [];

            for ($i = 0; $i < 3; $i++) {
                $bandStart = $wholeFloor + (int) floor($i * $step);
                $bandEnd = $i === 2
                    ? $wholeMax
                    : max($bandStart, $wholeFloor + (int) floor(($i + 1) * $step) - 1);

                $candidate = random_int($bandStart, $bandEnd);
                while (in_array($candidate, $picked, true)) {
                    $candidate = random_int($wholeFloor, $wholeMax);
                }
                $picked[] = $candidate;
            }

            sort($picked);

            return array_map(fn (int $dollars): float => round((float) $dollars, 2), $picked);
        }

        $step = $totalSpan / 3;
        $pickedCents = [];

        for ($i = 0; $i < 3; $i++) {
            $bandStart = $minCents + (int) floor($i * $step);
            $bandEnd = $i === 2
                ? $maxCents
                : max($bandStart, $minCents + (int) floor(($i + 1) * $step) - 1);

            $candidate = random_int($bandStart, $bandEnd);
            while (in_array($candidate, $pickedCents, true)) {
                $candidate = random_int($minCents, $maxCents);
            }
            $pickedCents[] = $candidate;
        }

        sort($pickedCents);

        return array_map(fn (int $cents): float => round($cents / 100, 2), $pickedCents);
    }

    public function isPriceAllowed(Product $product, float $offeredPrice): bool
    {
        $base = round((float) $product->base_price, 2);
        $floor = $this->maxDiscountFloor($product);
        $price = round($offeredPrice, 2);

        return $price >= $floor && $price < $base;
    }

    public function discountPercent(Product $product, float $offeredPrice): float
    {
        $base = (float) $product->base_price;
        if ($base <= 0) {
            return 0.0;
        }

        return round((1 - ($offeredPrice / $base)) * 100, 1);
    }

    public function assertPriceAllowed(Product $product, float $offeredPrice): void
    {
        if (! $this->isPriceAllowed($product, $offeredPrice)) {
            $floor = number_format($this->maxDiscountFloor($product), 2);
            $max = number_format((float) $product->base_price - 0.01, 2);

            throw new InvalidArgumentException("Offer must be between \${$floor} and \${$max} (max 10% discount).");
        }
    }
}
