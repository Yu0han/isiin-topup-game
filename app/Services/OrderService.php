<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Jobs\FulfillOrder;
use App\Models\Game;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Services\Payment\PaymentGateway;
use App\Services\Supplier\Supplier;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private readonly PaymentGateway $gateway,
        private readonly Supplier $supplier,
    ) {}

    /**
     * Buat pesanan baru. Harga selalu dihitung ulang di server, tidak pernah dipercaya dari browser.
     */
    public function create(Game $game, Product $product, PaymentMethod $method, array $data): Order
    {
        $fee = $method->feeFor($product->price);

        $order = Order::create([
            'invoice' => Order::newInvoice(),
            'game_id' => $game->id,
            'product_id' => $product->id,
            'payment_method_id' => $method->id,
            'account_id' => $data['account_id'],
            'zone_id' => $data['zone_id'] ?? null,
            'nickname' => $this->supplier->checkNickname($game, $data['account_id'], $data['zone_id'] ?? null),
            'whatsapp' => $data['whatsapp'] ?? null,
            'price' => $product->price,
            'fee' => $fee,
            'total' => $product->price + $fee,
            'status' => OrderStatus::Pending,
        ]);

        $payment = $this->gateway->createTransaction($order->load('game', 'product', 'paymentMethod'));

        $order->update([
            'payment_reference' => $payment->reference,
            'payment_payload' => $payment->payload,
            'expires_at' => $payment->expiresAt,
        ]);

        return $order;
    }

    /** Tandai pesanan sudah dibayar, lalu kirim ke supplier lewat antrean. */
    public function markPaid(Order $order): void
    {
        $updated = DB::transaction(function () use ($order) {
            $locked = Order::lockForUpdate()->find($order->id);

            if ($locked->status !== OrderStatus::Pending) {
                return false; // callback ganda diabaikan
            }

            $locked->update(['status' => OrderStatus::Paid, 'paid_at' => now()]);

            return true;
        });

        if ($updated) {
            FulfillOrder::dispatch($order->fresh());
        }
    }

    public function markExpired(Order $order): void
    {
        if ($order->status === OrderStatus::Pending) {
            $order->update(['status' => OrderStatus::Expired]);
        }
    }

    /** Dipanggil oleh job FulfillOrder. */
    public function fulfill(Order $order): void
    {
        if ($order->status !== OrderStatus::Paid) {
            return;
        }

        $order->update(['status' => OrderStatus::Processing]);

        $result = $this->supplier->topup($order);

        $order->update([
            'supplier_reference' => $result->reference,
            'supplier_note' => $result->note,
            'status' => match ($result->status) {
                'success' => OrderStatus::Success,
                'pending' => OrderStatus::Processing,
                default => OrderStatus::Failed,
            },
            'completed_at' => $result->status === 'pending' ? null : now(),
        ]);
    }
}
