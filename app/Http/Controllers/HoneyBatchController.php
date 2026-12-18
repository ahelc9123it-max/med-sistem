<?php

namespace App\Http\Controllers;

use App\Http\Requests\HoneyBatchStoreRequest;
use App\Http\Requests\HoneyBatchUpdateRequest;
use App\Models\HoneyBatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HoneyBatchController extends Controller
{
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

    public function store(HoneyBatchStoreRequest $request): RedirectResponse
    {
        $honeyBatch = HoneyBatch::create($request->validated());

        $request->session()->flash('honeyBatch.id', $honeyBatch->id);

        return redirect()->route('honeyBatches.index');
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
