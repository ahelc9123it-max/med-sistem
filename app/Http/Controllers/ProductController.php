<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\HoneyBatch;
use App\Services\HoneyProductionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;


class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::all();

        return view('product.index', [
            'products' => $products,
        ]);
    }

    public function create(Request $request): View
    {
        return view('product.create');
    }

    public function store(ProductStoreRequest $request): RedirectResponse
    {
        $product = Product::create($request->validated());

        $request->session()->flash('product.id', $product->id);

        return redirect()->route('products.index');
    }

    public function show(Request $request, Product $product): View
    {
        return view('product.show', [
            'product' => $product,
        ]);
    }

    public function edit(Request $request, Product $product): View
    {
        return view('product.edit', [
            'product' => $product,
        ]);
    }

    public function update(ProductUpdateRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        $request->session()->flash('product.id', $product->id);

        return redirect()->route('products.index');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index');
    }

    public function storeFromBatch(Request $request, HoneyBatch $honeyBatch, HoneyProductionService $productionService): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'weight_grams' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        try {
            $product = $productionService->createProductFromBatch($honeyBatch, $validated);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Kreiranje proizvoda nije uspelo.',
                'errors' => $e->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Proizvod je uspešno kreiran iz šarže.',
            'data' => $product,
        ], 201);
    }

}
