<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     */
    public function createOrder(User $customer, array $items, string $shippingAddress, ?string $notes = null): Order
    {
        if (empty($items)) {
            throw ValidationException::withMessages([
                'items' => 'Porudžbina mora sadržati barem jednu stavku.',
            ]);
        }

        return DB::transaction(function () use ($customer, $items, $shippingAddress, $notes) {
            $totalAmount = 0.0;
            $preparedItems = [];

            foreach ($items as $item) {
                $quantity = (int) ($item['quantity'] ?? 0);
                if ($quantity < 1) {
                    throw ValidationException::withMessages([
                        'items' => 'Količina proizvoda mora biti najmanje 1.',
                    ]);
                }

                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if (! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "Proizvod \"{$product->name}\" trenutno nije aktivan.",
                    ]);
                }

                if ($product->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Nema dovoljno zaliha za proizvod \"{$product->name}\" (dostupno: {$product->stock_quantity}).",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $subtotal = round($unitPrice * $quantity, 2);
                $totalAmount = round($totalAmount + $subtotal, 2);

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => $this->generateOrderNumber(),
                'status' => 'created',
                'total_amount' => $totalAmount,
                'shipping_address' => $shippingAddress,
                'notes' => $notes,
            ]);

            foreach ($preparedItems as $row) {
                $order->orderItems()->create([
                    'product_id' => $row['product']->id,
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $row['subtotal'],
                ]);

                $row['product']->decrement('stock_quantity', $row['quantity']);
            }

            return $order->load('orderItems.product');

        });
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

        private const ALLOWED_TRANSITIONS = [
        'created' => ['confirmed', 'cancelled'],
        'confirmed' => ['shipped', 'cancelled'],
        'shipped' => ['delivered'],
        'delivered' => [],
        'cancelled' => [],
    ];

    public function changeStatus(Order $order, string $newStatus): Order
    {
        $currentStatus = $order->status;
        $allowed = self::ALLOWED_TRANSITIONS[$currentStatus] ?? [];

        if (! in_array($newStatus, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => "Nedozvoljen prelaz statusa sa \"{$currentStatus}\" na \"{$newStatus}\".",
            ]);
        }

        return DB::transaction(function () use ($order, $newStatus) {
            if ($newStatus === 'cancelled') {
                $order->load('orderItems.product');
                foreach ($order->orderItems as $item) {
                    $item->product->increment('stock_quantity', $item->quantity);
                }
            }

            $order->update(['status' => $newStatus]);

            return $order->fresh();
        });
    }

}
