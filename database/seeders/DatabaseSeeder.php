<?php

namespace Database\Seeders;

use App\Models\HoneyBatch;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Korisnici (pčelar i kupac — bez 'role' kolone jer je nema u users migraciji)
        $beekeeper = User::firstOrCreate(
            ['email' => 'pcelar@med.rs'],
            [
                'name' => 'Aleksandar Pčelar',
                'password' => Hash::make('password'),
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'kupac@med.rs'],
            [
                'name' => 'Marko Kupac',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Šarže meda (HoneyBatch)
        $batchBagrem = HoneyBatch::firstOrCreate(
            ['batch_code' => 'BATCH-2026-001'],
            [
                'honey_type' => 'Bagremov med',
                'apiary_location' => 'Fruška gora',
                'harvested_at' => '2026-05-20',
                'quantity_kg' => 120.50,
                'status' => 'available',
            ]
        );

        $batchLipa = HoneyBatch::firstOrCreate(
            ['batch_code' => 'BATCH-2026-002'],
            [
                'honey_type' => 'Lipov med',
                'apiary_location' => 'Deliblatska peščara',
                'harvested_at' => '2026-06-25',
                'quantity_kg' => 85.00,
                'status' => 'available',
            ]
        );

        // 3. Proizvodi (Product)
        $prodBagrem = Product::firstOrCreate(
            ['name' => 'Bagremov med 1kg'],
            [
                'honey_batch_id' => $batchBagrem->id,
                'weight_grams' => 1000,
                'price' => 1200.00,
                'stock_quantity' => 50,
                'is_active' => true,
            ]
        );

        $prodLipa = Product::firstOrCreate(
            ['name' => 'Lipov med 500g'],
            [
                'honey_batch_id' => $batchLipa->id,
                'weight_grams' => 500,
                'price' => 700.00,
                'stock_quantity' => 40,
                'is_active' => true,
            ]
        );

        // 4. Primer porudžbine (Order + OrderItem)
        $order = Order::firstOrCreate(
            ['order_number' => 'ORD-2026-0001'],
            [
                'user_id' => $customer->id,
                'status' => 'created',
                'total_amount' => 3100.00,
                'shipping_address' => 'Bulevar kralja Aleksandra 73, Beograd',
                'notes' => 'Pozvati pre isporuke.',
            ]
        );

        OrderItem::firstOrCreate(
            [
                'order_id' => $order->id,
                'product_id' => $prodBagrem->id,
            ],
            [
                'quantity' => 2,
                'unit_price' => 1200.00,
                'subtotal' => 2400.00,
            ]
        );

        OrderItem::firstOrCreate(
            [
                'order_id' => $order->id,
                'product_id' => $prodLipa->id,
            ],
            [
                'quantity' => 1,
                'unit_price' => 700.00,
                'subtotal' => 700.00,
            ]
        );
    }
}
