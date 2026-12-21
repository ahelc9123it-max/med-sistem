<?php

namespace Tests\Feature;

use App\Models\HoneyBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HoneyProductionTest extends TestCase
{
    use RefreshDatabase;

    public function test_beekeeper_can_log_batch_and_create_product_reducing_batch_kg(): void
    {
        $user = User::factory()->create();

        $batchResponse = $this->actingAs($user)->postJson('/honey-batches', [
            'batch_code' => 'BATCH-2026-10',
            'honey_type' => 'Bagremov med',
            'apiary_location' => 'Fruška gora',
            'harvested_at' => '2026-05-15',
            'quantity_kg' => 50.00,
            'status' => 'available',
        ]);

        $batchResponse->assertCreated()
            ->assertJsonPath('data.batch_code', 'BATCH-2026-10');

        $batchId = $batchResponse->json('data.id');

        $productResponse = $this->actingAs($user)->postJson("/honey-batches/{$batchId}/products", [
            'name' => 'Bagremov med 1kg',
            'weight_grams' => 1000,
            'price' => 1200.00,
            'stock_quantity' => 15,
            'is_active' => true,
        ]);

        $productResponse->assertCreated()
            ->assertJsonPath('data.stock_quantity', 15);

        $this->assertDatabaseHas('honey_batches', [
            'id' => $batchId,
            'quantity_kg' => 35.00,
            'status' => 'available',
        ]);
    }

    public function test_rejects_product_creation_when_batch_lacks_quantity(): void
    {
        $user = User::factory()->create();
        $batch = HoneyBatch::create([
            'batch_code' => 'BATCH-LOW-01',
            'honey_type' => 'Lipov med',
            'apiary_location' => 'Deliblatska peščara',
            'harvested_at' => '2026-06-01',
            'quantity_kg' => 5.00,
            'status' => 'available',
        ]);

        $response = $this->actingAs($user)->postJson("/honey-batches/{$batch->id}/products", [
            'name' => 'Lipov med 1kg',
            'weight_grams' => 1000,
            'price' => 1100.00,
            'stock_quantity' => 10,
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('products', 0);
    }
}
