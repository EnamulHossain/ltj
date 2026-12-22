<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function switch(Request $request): RedirectResponse
    {
        $currencies = array_keys(config('ltj_commerce.currencies', ['USD' => []]));

        $data = $request->validate([
            'currency' => ['required', 'string', 'in:'.implode(',', $currencies)],
        ]);

        $request->session()->put('ltj_currency', $data['currency']);

        return back()->with('success', "Currency switched to {$data['currency']}.");
    }
}
