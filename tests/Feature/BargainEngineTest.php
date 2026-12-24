<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Commerce\Models\CartItem;
use App\Modules\Commerce\Models\Collection;
use App\Modules\Commerce\Models\Order;
use App\Modules\Commerce\Models\Product;
use App\Modules\CommercialEngines\Models\BargainOffer;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BargainEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    private function createProduct(float $basePrice = 240.00, ?float $minBargain = 195.00): Product
    {
        $collection = Collection::create([
            'name' => 'Every 45 Test',
            'slug' => 'every-45-test-'.uniqid(),
            'type' => 'every_45',
            'status' => 'active',
        ]);

        return Product::create([
            'collection_id' => $collection->id,
            'sku' => 'LTJ-BARG-'.uniqid(),
            'name' => 'Architectural Test Bomber',
            'slug' => 'arch-test-bomber-'.uniqid(),
            'tier' => 'fast',
            'base_price' => $basePrice,
            'min_bargain_price' => $minBargain,
            'auto_accept_bargain_price' => round($basePrice * 0.92, 2),
            'stock_qty' => 25,
            'status' => 'active',
        ]);
    }

    private function createCustomer(): User
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $user->assignRole('customer');

        return $user;
    }

    private function createSeller(): User
    {
        $user = User::factory()->create(['role' => 'merchandiser', 'status' => 'active']);
        $user->assignRole('merchandiser');

        return $user;
    }

    public function test_bargain_options_returns_three_distinct_prices_capped_at_ten_percent_discount(): void
    {
        $customer = $this->createCustomer();

        foreach ([240.00, 145.00, 25.00, 12.50] as $basePrice) {
            $product = $this->createProduct($basePrice, round($basePrice * 0.80, 2));
            $minAllowed = round($basePrice * 0.90, 2);

            $response = $this->actingAs($customer)->getJson("/products/{$product->id}/bargain-options");
            $response->assertOk()
                ->assertJsonCount(3, 'options');
            $this->assertEquals($minAllowed, (float) $response->json('floor_price'));

            $prices = collect($response->json('options'))->pluck('price')->map(fn ($v) => (float) $v)->all();
            $this->assertCount(3, array_unique($prices), 'Generated 3 prices must be distinct.');

            foreach ($prices as $price) {
                $this->assertGreaterThanOrEqual($minAllowed, $price);
                $this->assertLessThan($basePrice, $price);
            }
        }
    }

    public function test_offer_exceeding_ten_percent_discount_or_tampered_option_is_rejected(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct(240.00, 195.00);

        // Over 10% discount (floor is $216.00)
        $this->actingAs($customer)->post("/products/{$product->id}/bargain", [
            'offered_price' => 200.00,
        ])->assertSessionHasErrors('offered_price');

        // Tampered price not in the 3 generated session options
        $optionsRes = $this->actingAs($customer)->getJson("/products/{$product->id}/bargain-options")->assertOk();
        $generated = collect($optionsRes->json('options'))->pluck('price')->map(fn ($v) => (float) $v)->all();

        $otherPrice = 216.00;
        while (in_array($otherPrice, $generated, true)) {
            $otherPrice += 0.50;
        }

        $this->actingAs($customer)->post("/products/{$product->id}/bargain", [
            'offered_price' => $otherPrice,
        ])->assertSessionHasErrors('offered_price');

        $this->assertDatabaseCount('bargain_offers', 0);
    }

    public function test_customer_submits_option_seller_rejects_and_customer_sets_new_price(): void
    {
        $customer = $this->createCustomer();
        $seller = $this->createSeller();
        $product = $this->createProduct(240.00, 195.00);

        $optionsRes = $this->actingAs($customer)->getJson("/products/{$product->id}/bargain-options")->assertOk();
        $chosen = (float) $optionsRes->json('options.0.price');

        $this->actingAs($customer)->post("/products/{$product->id}/bargain", [
            'offered_price' => $chosen,
        ])->assertRedirect();

        $offer = BargainOffer::firstOrFail();
        $this->assertSame('pending', $offer->status);
        $this->assertSame(1, $offer->attempts);

        // Seller rejects with note
        $this->actingAs($seller)->patch("/admin/bargains/{$offer->id}", [
            'status' => 'rejected',
            'rejection_reason' => 'Please offer closer to $230.',
        ])->assertRedirect();

        $offer->refresh();
        $this->assertSame('rejected', $offer->status);
        $this->assertSame('Please offer closer to $230.', $offer->rejection_reason);

        // Re-offer exceeding 10% discount is blocked
        $this->actingAs($customer)->patch("/bargains/{$offer->id}/reoffer", [
            'offered_price' => 210.00,
        ])->assertSessionHasErrors('offered_price');

        // Customer sets valid new price ($230.00)
        $this->actingAs($customer)->patch("/bargains/{$offer->id}/reoffer", [
            'offered_price' => 230.00,
        ])->assertRedirect();

        $offer->refresh();
        $this->assertSame('pending', $offer->status);
        $this->assertSame(230.00, (float) $offer->offered_price);
        $this->assertSame(2, $offer->attempts);
        $this->assertNull($offer->rejection_reason);
    }

    public function test_seller_counter_and_customer_accept_counter_flow(): void
    {
        $customer = $this->createCustomer();
        $otherCustomer = $this->createCustomer();
        $seller = $this->createSeller();
        $product = $this->createProduct(240.00, 195.00);

        $offer = BargainOffer::create([
            'product_id' => $product->id,
            'user_id' => $customer->id,
            'offered_price' => 218.00,
            'status' => 'pending',
            'attempts' => 1,
            'expires_at' => now()->addHours(48),
        ]);

        $this->actingAs($seller)->patch("/admin/bargains/{$offer->id}", [
            'status' => 'countered',
            'counter_price' => 232.00,
        ])->assertRedirect();

        // Another user cannot accept this counter
        $this->actingAs($otherCustomer)->post("/bargains/{$offer->id}/accept-counter")->assertForbidden();

        // Customer accepts counter
        $this->actingAs($customer)->post("/bargains/{$offer->id}/accept-counter")->assertRedirect();
        $offer->refresh();
        $this->assertSame('accepted', $offer->status);
        $this->assertSame(232.00, $offer->effectivePrice());

        // Add to cart at negotiated counter price
        $this->actingAs($customer)->post("/bargains/{$offer->id}/add-to-cart")->assertRedirect('/cart');
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $customer->id,
            'bargain_offer_id' => $offer->id,
            'unit_price' => '232.00',
            'quantity' => 1,
        ]);
    }

    public function test_accepted_bargain_checkout_locks_quantity_creates_bargain_order_and_marks_redeemed(): void
    {
        $customer = $this->createCustomer();
        $seller = $this->createSeller();
        $product = $this->createProduct(240.00, 195.00);

        $offer = BargainOffer::create([
            'product_id' => $product->id,
            'user_id' => $customer->id,
            'offered_price' => 225.00,
            'counter_price' => 235.00,
            'status' => 'pending',
            'attempts' => 2,
            'expires_at' => now()->addHours(48),
        ]);

        // Seller accepts customer's new offer (clears old counter_price)
        $this->actingAs($seller)->patch("/admin/bargains/{$offer->id}", [
            'status' => 'accepted',
        ])->assertRedirect();

        $offer->refresh();
        $this->assertNull($offer->counter_price);
        $this->assertSame(225.00, $offer->effectivePrice());

        // Add bargain item to cart and verify quantity cannot be inflated
        $this->actingAs($customer)->post("/bargains/{$offer->id}/add-to-cart")->assertRedirect('/cart');
        $cartItem = CartItem::where('bargain_offer_id', $offer->id)->firstOrFail();

        $this->actingAs($customer)->patch("/cart/{$cartItem->id}", ['quantity' => 5])->assertStatus(422);
        $this->assertSame(1, $cartItem->fresh()->quantity);

        // Complete checkout
        $this->actingAs($customer)->post('/checkout', [
            'delivery_mode' => 'standard',
        ])->assertRedirect('/dashboard');

        $order = Order::where('user_id', $customer->id)->latest()->firstOrFail();
        $this->assertSame('bargain', $order->order_type);
        $this->assertSame('225.00', (string) $order->subtotal);
        $this->assertSame('225.00', (string) $order->total_amount);

        $offer->refresh();
        $this->assertNotNull($offer->redeemed_at);

        // Redeemed offer cannot be re-added or re-offered
        $this->actingAs($customer)->post("/bargains/{$offer->id}/add-to-cart")->assertStatus(422);
        $this->actingAs($customer)->patch("/bargains/{$offer->id}/reoffer", ['offered_price' => 230.00])->assertStatus(422);

        // Customer can now initiate a fresh bargain on the product
        $this->actingAs($customer)->getJson("/products/{$product->id}/bargain-options")
            ->assertOk()
            ->assertJsonPath('active_offer', null)
            ->assertJsonCount(3, 'options');
    }
}
