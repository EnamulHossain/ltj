<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Modules\Passport\Models\ProductPassport;
use Inertia\Inertia;
use Inertia\Response;

class PassportController extends Controller
{
    public function show(string $qrCode): Response
    {
        $passport = ProductPassport::with([
            'product:id,sku,name,tier,description',
            'order:id,order_number,humanity_contribution_id',
            'designer:id,name,membership_tier',
        ])->where('qr_code', $qrCode)->firstOrFail();

        return Inertia::render('Passport', [
            'passport' => $passport,
        ]);
    }
}
