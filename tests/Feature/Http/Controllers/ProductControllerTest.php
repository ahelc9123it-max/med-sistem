<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\HoneyBatch;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\ProductController
 */
final class ProductControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $products = Product::factory()->count(3)->create();

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertViewHas('products', $products);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('products.create'));

        $response->assertOk();
        $response->assertViewIs('product.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\ProductController::class,
            'store',
            \App\Http\Requests\ProductStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $honey_batch = HoneyBatch::factory()->create();
        $name = fake()->name();
        $weight_grams = fake()->randomNumber();
        $price = fake()->randomFloat(/** decimal_attributes **/);
        $stock_quantity = fake()->randomNumber();
        $is_active = fake()->boolean();

        $response = $this->post(route('products.store'), [
            'honey_batch_id' => $honey_batch->id,
            'name' => $name,
            'weight_grams' => $weight_grams,
            'price' => $price,
            'stock_quantity' => $stock_quantity,
            'is_active' => $is_active,
        ]);

        $products = Product::query()
            ->where('honey_batch_id', $honey_batch->id)
            ->where('name', $name)
            ->where('weight_grams', $weight_grams)
            ->where('price', $price)
            ->where('stock_quantity', $stock_quantity)
            ->where('is_active', $is_active)
            ->get();
        $this->assertCount(1, $products);
        $product = $products->first();

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('product.id', $product->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $product = Product::factory()->create();

        $response = $this->get(route('products.show', $product));

        $response->assertOk();
        $response->assertViewIs('product.show');
        $response->assertViewHas('product', $product);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $product = Product::factory()->create();

        $response = $this->get(route('products.edit', $product));

        $response->assertOk();
        $response->assertViewIs('product.edit');
        $response->assertViewHas('product', $product);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\ProductController::class,
            'update',
            \App\Http\Requests\ProductUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $product = Product::factory()->create();
        $honey_batch = HoneyBatch::factory()->create();
        $name = fake()->name();
        $weight_grams = fake()->randomNumber();
        $price = fake()->randomFloat(/** decimal_attributes **/);
        $stock_quantity = fake()->randomNumber();
        $is_active = fake()->boolean();

        $response = $this->put(route('products.update', $product), [
            'honey_batch_id' => $honey_batch->id,
            'name' => $name,
            'weight_grams' => $weight_grams,
            'price' => $price,
            'stock_quantity' => $stock_quantity,
            'is_active' => $is_active,
        ]);

        $product->refresh();

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('product.id', $product->id);

        $this->assertEquals($honey_batch->id, $product->honey_batch_id);
        $this->assertEquals($name, $product->name);
        $this->assertEquals($weight_grams, $product->weight_grams);
        $this->assertEquals($price, $product->price);
        $this->assertEquals($stock_quantity, $product->stock_quantity);
        $this->assertEquals($is_active, $product->is_active);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $product = Product::factory()->create();

        $response = $this->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));

        $this->assertModelMissing($product);
    }
}
