<?php

namespace Tests\Feature;

use App\Models\HoneyBatch;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_order_calculates_total_and_decrements_stock(): void
    {
        $user = User::factory()->create();

        $batch = HoneyBatch::create([
            'batch_code' => 'BATCH-TEST-01',
            'honey_type' => 'Bagremov med',
            'apiary_location' => 'Fruška gora',
            'harvested_at' => '2026-05-20',
            'quantity_kg' => 100.00,
            'status' => 'available',
        ]);

        $product = Product::create([
            'honey_batch_id' => $batch->id,
            'name' => 'Bagremov med 1kg',
            'weight_grams' => 1000,
            'price' => 1200.00,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->postJson('/orders', [
            'shipping_address' => 'Bulevar kralja Aleksandra 73, Beograd',
            'notes' => 'Pozvati pre dostave',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.total_amount', '3600.00')
            ->assertJsonPath('data.status', 'created');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_amount' => 3600.00,
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 3,
            'subtotal' => 3600.00,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 7,
        ]);
    }

    public function test_rejects_order_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create();

        $batch = HoneyBatch::create([
            'batch_code' => 'BATCH-TEST-02',
            'honey_type' => 'Lipov med',
            'apiary_location' => 'Deliblatska peščara',
            'harvested_at' => '2026-06-25',
            'quantity_kg' => 50.00,
            'status' => 'available',
        ]);

        $product = Product::create([
            'honey_batch_id' => $batch->id,
            'name' => 'Lipov med 500g',
            'weight_grams' => 500,
            'price' => 700.00,
            'stock_quantity' => 2,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->postJson('/orders', [
            'shipping_address' => 'Nemanjina 4, Beograd',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5],
            ],
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 2,
        ]);
    }
}
