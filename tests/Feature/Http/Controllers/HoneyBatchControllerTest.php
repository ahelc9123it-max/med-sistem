<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\HoneyBatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\HoneyBatchController
 */
final class HoneyBatchControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $honeyBatches = HoneyBatch::factory()->count(3)->create();

        $response = $this->get(route('honey-batches.index'));

        $response->assertOk();
        $response->assertViewIs('honeyBatch.index');
        $response->assertViewHas('honeyBatches', $honeyBatches);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('honey-batches.create'));

        $response->assertOk();
        $response->assertViewIs('honeyBatch.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\HoneyBatchController::class,
            'store',
            \App\Http\Requests\HoneyBatchStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $batch_code = fake()->word();
        $honey_type = fake()->word();
        $apiary_location = fake()->word();
        $harvested_at = Carbon::parse(fake()->date());
        $quantity_kg = fake()->randomFloat(/** decimal_attributes **/);
        $status = fake()->word();

        $response = $this->post(route('honey-batches.store'), [
            'batch_code' => $batch_code,
            'honey_type' => $honey_type,
            'apiary_location' => $apiary_location,
            'harvested_at' => $harvested_at->toDateString(),
            'quantity_kg' => $quantity_kg,
            'status' => $status,
        ]);

        $honeyBatches = HoneyBatch::query()
            ->where('batch_code', $batch_code)
            ->where('honey_type', $honey_type)
            ->where('apiary_location', $apiary_location)
            ->where('harvested_at', $harvested_at)
            ->where('quantity_kg', $quantity_kg)
            ->where('status', $status)
            ->get();
        $this->assertCount(1, $honeyBatches);
        $honeyBatch = $honeyBatches->first();

        $response->assertRedirect(route('honeyBatches.index'));
        $response->assertSessionHas('honeyBatch.id', $honeyBatch->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $honeyBatch = HoneyBatch::factory()->create();

        $response = $this->get(route('honey-batches.show', $honeyBatch));

        $response->assertOk();
        $response->assertViewIs('honeyBatch.show');
        $response->assertViewHas('honeyBatch', $honeyBatch);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $honeyBatch = HoneyBatch::factory()->create();

        $response = $this->get(route('honey-batches.edit', $honeyBatch));

        $response->assertOk();
        $response->assertViewIs('honeyBatch.edit');
        $response->assertViewHas('honeyBatch', $honeyBatch);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\HoneyBatchController::class,
            'update',
            \App\Http\Requests\HoneyBatchUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $honeyBatch = HoneyBatch::factory()->create();
        $batch_code = fake()->word();
        $honey_type = fake()->word();
        $apiary_location = fake()->word();
        $harvested_at = Carbon::parse(fake()->date());
        $quantity_kg = fake()->randomFloat(/** decimal_attributes **/);
        $status = fake()->word();

        $response = $this->put(route('honey-batches.update', $honeyBatch), [
            'batch_code' => $batch_code,
            'honey_type' => $honey_type,
            'apiary_location' => $apiary_location,
            'harvested_at' => $harvested_at->toDateString(),
            'quantity_kg' => $quantity_kg,
            'status' => $status,
        ]);

        $honeyBatch->refresh();

        $response->assertRedirect(route('honeyBatches.index'));
        $response->assertSessionHas('honeyBatch.id', $honeyBatch->id);

        $this->assertEquals($batch_code, $honeyBatch->batch_code);
        $this->assertEquals($honey_type, $honeyBatch->honey_type);
        $this->assertEquals($apiary_location, $honeyBatch->apiary_location);
        $this->assertEquals($harvested_at, $honeyBatch->harvested_at);
        $this->assertEquals($quantity_kg, $honeyBatch->quantity_kg);
        $this->assertEquals($status, $honeyBatch->status);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $honeyBatch = HoneyBatch::factory()->create();

        $response = $this->delete(route('honey-batches.destroy', $honeyBatch));

        $response->assertRedirect(route('honeyBatches.index'));

        $this->assertModelMissing($honeyBatch);
    }
}
