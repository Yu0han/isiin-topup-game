<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Game;
use App\Models\Order;
use App\Models\PaymentMethod;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    private function ml(): Game
    {
        return Game::where('slug', 'mobile-legends')->firstOrFail();
    }

    public function test_home_lists_active_games(): void
    {
        $this->get('/')->assertOk()->assertSee('Mobile Legends')->assertSee('Valorant');
    }

    public function test_game_page_shows_account_fields(): void
    {
        $this->get('/game/mobile-legends')->assertOk()->assertSee('User ID')->assertSee('Zone ID');
    }

    public function test_order_total_is_calculated_on_the_server(): void
    {
        $game = $this->ml();
        $product = $game->products()->where('name', '86 Diamond')->first();
        $qris = PaymentMethod::where('code', 'QRIS')->first();

        $this->post("/game/{$game->slug}/order", [
            'account_id' => '12345678',
            'zone_id' => '1234',
            'product_id' => $product->id,
            'payment_method_id' => $qris->id,
            'price' => 1, // diabaikan
        ])->assertRedirect();

        $order = Order::sole();
        $this->assertSame(24000, $order->price);
        $this->assertSame((int) ceil(24000 * 0.7 / 100), $order->fee);
        $this->assertSame($order->price + $order->fee, $order->total);
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertNotNull($order->payment_payload['qr_string'] ?? null);
        $this->assertNotNull($order->nickname);
    }

    public function test_zone_is_required_for_games_that_need_it(): void
    {
        $game = $this->ml();

        $this->post("/game/{$game->slug}/order", [
            'account_id' => '12345678',
            'product_id' => $game->products()->first()->id,
            'payment_method_id' => PaymentMethod::first()->id,
        ])->assertSessionHasErrors('zone_id');
    }

    public function test_product_from_another_game_is_rejected(): void
    {
        $ff = Game::where('slug', 'free-fire')->first();

        $this->post('/game/mobile-legends/order', [
            'account_id' => '12345678',
            'zone_id' => '1234',
            'product_id' => $ff->products()->first()->id,
            'payment_method_id' => PaymentMethod::first()->id,
        ])->assertSessionHasErrors('product_id');
    }

    public function test_simulated_payment_completes_the_order(): void
    {
        $order = $this->placeOrder('12345678');

        $this->post("/pesanan/{$order->invoice}/simulasi-bayar")->assertRedirect();

        $order->refresh();
        $this->assertSame(OrderStatus::Success, $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertNotNull($order->supplier_reference);

        $this->getJson("/pesanan/{$order->invoice}/status")
            ->assertJson(['status' => 'success', 'step' => 3, 'final' => true]);
    }

    public function test_supplier_failure_marks_order_failed(): void
    {
        $order = $this->placeOrder('99990000'); // akhiran 0000 = gagal di supplier simulasi

        $this->post("/pesanan/{$order->invoice}/simulasi-bayar");

        $this->assertSame(OrderStatus::Failed, $order->refresh()->status);
    }

    public function test_paying_twice_does_not_process_twice(): void
    {
        $order = $this->placeOrder('12345678');

        $this->post("/pesanan/{$order->invoice}/simulasi-bayar");
        $reference = $order->refresh()->supplier_reference;
        $this->post("/pesanan/{$order->invoice}/simulasi-bayar");

        $this->assertSame($reference, $order->refresh()->supplier_reference);
    }

    public function test_unpaid_order_expires(): void
    {
        $order = $this->placeOrder('12345678');
        $this->travel(16)->minutes();

        $this->getJson("/pesanan/{$order->invoice}/status")->assertJson(['status' => 'expired']);
    }

    public function test_lookup_redirects_to_order(): void
    {
        $order = $this->placeOrder('12345678');

        $this->get('/cek-pesanan?invoice='.strtolower($order->invoice))
            ->assertRedirect("/pesanan/{$order->invoice}");
        $this->get('/cek-pesanan?invoice=INV-TIDAK-ADA')->assertSee('tidak ditemukan');
    }

    public function test_webhook_rejects_invalid_signature(): void
    {
        $this->postJson('/webhooks/payment', ['reference' => 'X', 'status' => 'PAID'])->assertForbidden();
    }

    private function placeOrder(string $accountId): Order
    {
        $game = $this->ml();

        $this->post("/game/{$game->slug}/order", [
            'account_id' => $accountId,
            'zone_id' => '1234',
            'product_id' => $game->products()->first()->id,
            'payment_method_id' => PaymentMethod::where('code', 'BCAVA')->first()->id,
        ]);

        return Order::latest('id')->firstOrFail();
    }
}
