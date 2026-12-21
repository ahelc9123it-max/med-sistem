<?php

namespace App\Http\Controllers;

use App\Http\Requests\HoneyBatchUpdateRequest;
use App\Models\HoneyBatch;
use App\Services\HoneyProductionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HoneyBatchController extends Controller
{
    public function __construct(private readonly HoneyProductionService $productionService) {}

    public function index(Request $request): View
    {
        $honeyBatches = HoneyBatch::all();

        return view('honeyBatch.index', [
            'honeyBatches' => $honeyBatches,
        ]);
    }

    public function create(Request $request): View
    {
        return view('honeyBatch.create');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'batch_code' => ['required', 'string', 'max:40', 'unique:honey_batches,batch_code'],
            'honey_type' => ['required', 'string', 'max:100'],
            'apiary_location' => ['required', 'string', 'max:150'],
            'harvested_at' => ['required', 'date'],
            'quantity_kg' => ['required', 'numeric', 'gt:0'],
            'status' => ['nullable', 'string', 'in:harvested,available,depleted'],
        ]);

        $batch = $this->productionService->logBatch($validated);

        return response()->json([
            'message' => 'Šarža meda je uspešno evidentirana.',
            'data' => $batch,
        ], 201);
    }

    public function show(Request $request, HoneyBatch $honeyBatch): View
    {
        return view('honeyBatch.show', [
            'honeyBatch' => $honeyBatch,
        ]);
    }

    public function edit(Request $request, HoneyBatch $honeyBatch): View
    {
        return view('honeyBatch.edit', [
            'honeyBatch' => $honeyBatch,
        ]);
    }

    public function update(HoneyBatchUpdateRequest $request, HoneyBatch $honeyBatch): RedirectResponse
    {
        $honeyBatch->update($request->validated());

        $request->session()->flash('honeyBatch.id', $honeyBatch->id);

        return redirect()->route('honeyBatches.index');
    }

    public function destroy(Request $request, HoneyBatch $honeyBatch): RedirectResponse
    {
        $honeyBatch->delete();

        return redirect()->route('honeyBatches.index');
    }
}
