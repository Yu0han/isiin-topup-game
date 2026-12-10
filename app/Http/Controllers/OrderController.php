<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Game;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\Payment\PaymentGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orders) {}

    public function store(StoreOrderRequest $request, Game $game): RedirectResponse
    {
        $order = $this->orders->create(
            $game,
            Product::findOrFail($request->integer('product_id')),
            PaymentMethod::findOrFail($request->integer('payment_method_id')),
            $request->validated(),
        );

        return redirect()->route('orders.show', $order);
    }

    public function show(Order $order, PaymentGateway $gateway): View
    {
        $this->expireIfLate($order);

        return view('orders.show', [
            'order' => $order->load('game', 'product', 'paymentMethod'),
            'simulated' => $gateway->isSimulated(),
        ]);
    }

    /** Dipakai halaman status untuk polling tiap beberapa detik. */
    public function status(Order $order): JsonResponse
    {
        $this->expireIfLate($order);

        return response()->json([
            'status' => $order->status->value,
            'label' => $order->status->label(),
            'step' => $order->status->step(),
            'final' => $order->status->isFinal(),
            'note' => $order->supplier_note,
            'serial' => $order->supplier_reference,
        ]);
    }

    /** Hanya tersedia saat PAYMENT_DRIVER=simulated. */
    public function simulatePayment(Order $order, PaymentGateway $gateway): RedirectResponse
    {
        abort_unless($gateway->isSimulated(), 404);

        $this->orders->markPaid($order);

        return redirect()->route('orders.show', $order);
    }

    public function lookup(Request $request): View|RedirectResponse
    {
        if ($invoice = trim((string) $request->query('invoice'))) {
            $order = Order::where('invoice', strtoupper($invoice))->first();

            if ($order) {
                return redirect()->route('orders.show', $order);
            }

            return view('orders.lookup', ['invoice' => $invoice, 'notFound' => true]);
        }

        return view('orders.lookup', ['invoice' => '', 'notFound' => false]);
    }

    private function expireIfLate(Order $order): void
    {
        if ($order->status === OrderStatus::Pending && $order->expires_at?->isPast()) {
            $this->orders->markExpired($order);
        }
    }
}
