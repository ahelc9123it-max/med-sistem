{{--
    @extends('layouts.app')

    @section('content')
        product.index template
    @endsection
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Proizvodi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="flex gap-4 text-sm">
                <a href="{{ route('dashboard') }}" class="underline">Dashboard</a>
                <a href="{{ route('honey-batches.index') }}" class="underline">Šarže meda</a>
                <a href="{{ route('orders.index') }}" class="underline">Porudžbine</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2 pr-4">ID</th>
                            <th class="py-2 pr-4">Naziv</th>
                            <th class="py-2 pr-4">Težina (g)</th>
                            <th class="py-2 pr-4">Cena</th>
                            <th class="py-2 pr-4">Zalihe</th>
                            <th class="py-2 pr-4">Aktivan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr class="border-b">
                                <td class="py-2 pr-4">{{ $product->id }}</td>
                                <td class="py-2 pr-4">{{ $product->name }}</td>
                                <td class="py-2 pr-4">{{ $product->weight_grams }}</td>
                                <td class="py-2 pr-4">{{ $product->price }}</td>
                                <td class="py-2 pr-4">{{ $product->stock_quantity }}</td>
                                <td class="py-2 pr-4">{{ $product->is_active ? 'Da' : 'Ne' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-gray-500">Nema proizvoda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
