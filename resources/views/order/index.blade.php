{{--
    @extends('layouts.app')

    @section('content')
        order.index template
    @endsection
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Porudžbine
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="flex gap-4 text-sm">
                <a href="{{ route('dashboard') }}" class="underline">Dashboard</a>
                <a href="{{ route('honey-batches.index') }}" class="underline">Šarže meda</a>
                <a href="{{ route('products.index') }}" class="underline">Proizvodi</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2 pr-4">ID</th>
                            <th class="py-2 pr-4">Broj porudžbine</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2 pr-4">Ukupno</th>
                            <th class="py-2 pr-4">Adresa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr class="border-b">
                                <td class="py-2 pr-4">{{ $order->id }}</td>
                                <td class="py-2 pr-4">{{ $order->order_number }}</td>
                                <td class="py-2 pr-4">{{ $order->status }}</td>
                                <td class="py-2 pr-4">{{ $order->total_amount }}</td>
                                <td class="py-2 pr-4">{{ $order->shipping_address }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-gray-500">Nema porudžbina.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
