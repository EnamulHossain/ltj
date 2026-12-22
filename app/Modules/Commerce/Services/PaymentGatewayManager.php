<?php

namespace App\Modules\Commerce\Services;

use Illuminate\Support\Str;

class PaymentGatewayManager
{
    /**
     * Authorize or initialize a payment intent for the given gateway.
     * Wire real Stripe / SSLCommerz / PayPal SDK keys via .env when going live.
     *
     * @return array{gateway: string, transaction_ref: string, status: string}
     */
    public function charge(string $gateway, float $amount, string $currency, string $orderNumber): array
    {
        $supported = array_keys(config('ltj_commerce.currencies', ['USD' => []]));
        $safeCurrency = in_array($currency, $supported, true) ? $currency : 'USD';

        $prefix = match ($gateway) {
            'stripe' => 'STR',
            'sslcommerz' => 'SSL',
            'paypal' => 'PPL',
            default => 'PAY',
        };

        return [
            'gateway' => $gateway,
            'currency' => $safeCurrency,
            'amount' => round($amount, 2),
            'transaction_ref' => "{$prefix}-{$orderNumber}-".strtoupper(Str::random(6)),
            'status' => 'paid',
        ];
    }
}
