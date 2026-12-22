<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'role' => $request->user()->role,
                    'membership_tier' => $request->user()->membership_tier,
                    'points_balance' => $request->user()->points_balance,
                    'anniversary_credit_balance' => (float) $request->user()->anniversary_credit_balance,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'cartCount' => fn () => $request->user()
                ? \App\Modules\Commerce\Models\CartItem::where('user_id', $request->user()->id)->sum('quantity')
                : \App\Modules\Commerce\Models\CartItem::where('session_id', $request->session()->getId())->sum('quantity'),
            'currency' => function () use ($request) {
                $code = $request->session()->get('ltj_currency', config('ltj_commerce.default_currency', 'USD'));
                $currencies = config('ltj_commerce.currencies', []);
                $info = $currencies[$code] ?? ['symbol' => '$', 'rate' => 1.00, 'label' => 'US Dollar'];

                return [
                    'code' => $code,
                    'symbol' => $info['symbol'],
                    'rate' => (float) $info['rate'],
                    'available' => array_keys($currencies),
                ];
            },
        ];
    }
}
