<?php

namespace Tests\Feature;

use App\Models\HoneyBatch;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateOrderStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_allows_valid_status_transition(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-STATUS-01',
            'status' => 'created',
            'total_amount' => 1200.00,
            'shipping_address' => 'Kralja Petra 10, Beograd',
        ]);

        $response = $this->actingAs($user)->patchJson("/orders/{$order->id}/status", [
            'status' => 'confirmed',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.status', 'confirmed');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_rejects_invalid_status_transition(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-STATUS-02',
            'status' => 'created',
            'total_amount' => 1200.00,
            'shipping_address' => 'Kralja Petra 10, Beograd',
        ]);

        $response = $this->actingAs($user)->patchJson("/orders/{$order->id}/status", [
            'status' => 'delivered',
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'created',
        ]);
    }

    public function test_cancelling_order_restores_product_stock(): void
    {
        $user = User::factory()->create();
        $batch = HoneyBatch::create([
            'batch_code' => 'BATCH-CANCEL-01',
            'honey_type' => 'Livadski med',
            'apiary_location' => 'Zlatibor',
            'harvested_at' => '2026-07-01',
            'quantity_kg' => 60.00,
            'status' => 'available',
        ]);

        $product = Product::create([
            'honey_batch_id' => $batch->id,
            'name' => 'Livadski med 1kg',
            'weight_grams' => 1000,
            'price' => 1000.00,
            'stock_quantity' => 8,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-CANCEL-01',
            'status' => 'created',
            'total_amount' => 2000.00,
            'shipping_address' => 'Kralja Petra 10, Beograd',
        ]);

        $order->orderItems()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 1000.00,
            'subtotal' => 2000.00,
        ]);

        $response = $this->actingAs($user)->patchJson("/orders/{$order->id}/status", [
            'status' => 'cancelled',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.status', 'cancelled');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 10,
        ]);
    }
}
