{{--
    @extends('layouts.app')

    @section('content')
        honeyBatch.index template
    @endsection
--}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Šarže meda
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="flex gap-4 text-sm">
                <a href="{{ route('dashboard') }}" class="underline">Dashboard</a>
                <a href="{{ route('products.index') }}" class="underline">Proizvodi</a>
                <a href="{{ route('orders.index') }}" class="underline">Porudžbine</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2 pr-4">ID</th>
                            <th class="py-2 pr-4">Šifra</th>
                            <th class="py-2 pr-4">Vrsta</th>
                            <th class="py-2 pr-4">Lokacija</th>
                            <th class="py-2 pr-4">Količina (kg)</th>
                            <th class="py-2 pr-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($honeyBatches as $batch)
                            <tr class="border-b">
                                <td class="py-2 pr-4">{{ $batch->id }}</td>
                                <td class="py-2 pr-4">{{ $batch->batch_code }}</td>
                                <td class="py-2 pr-4">{{ $batch->honey_type }}</td>
                                <td class="py-2 pr-4">{{ $batch->apiary_location }}</td>
                                <td class="py-2 pr-4">{{ $batch->quantity_kg }}</td>
                                <td class="py-2 pr-4">{{ $batch->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-gray-500">Nema evidentiranih šarži.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
