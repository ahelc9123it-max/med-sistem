<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderUpdateRequest;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): View
    {
        $orders = Order::all();

        return view('order.index', [
            'orders' => $orders,
        ]);
    }

    public function create(Request $request): View
    {
        return view('order.create');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $user = $request->user() ?? User::query()->firstOrFail();

        try {
            $order = $this->orderService->createOrder(
                customer: $user,
                items: $validated['items'],
                shippingAddress: $validated['shipping_address'],
                notes: $validated['notes'] ?? null,
            );
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Porudžbina nije uspela.',
                'errors' => $e->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Porudžbina je uspešno kreirana.',
            'data' => $order,
        ], 201);
    }

    public function show(Request $request, Order $order): View
    {
        return view('order.show', [
            'order' => $order,
        ]);
    }

    public function edit(Request $request, Order $order): View
    {
        return view('order.edit', [
            'order' => $order,
        ]);
    }

    public function update(OrderUpdateRequest $request, Order $order): RedirectResponse
    {
        $order->update($request->validated());

        $request->session()->flash('order.id', $order->id);

        return redirect()->route('orders.index');
    }

    public function destroy(Request $request, Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index');
    }
    
    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:created,confirmed,shipped,delivered,cancelled'],
        ]);

        try {
            $updatedOrder = $this->orderService->changeStatus($order, $validated['status']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Promena statusa nije uspela.',
                'errors' => $e->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Status porudžbine je uspešno ažuriran.',
            'data' => $updatedOrder,
        ]);
    }

}
