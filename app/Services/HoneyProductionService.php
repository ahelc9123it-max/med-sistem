<?php

namespace App\Services;

use App\Models\HoneyBatch;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HoneyProductionService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function logBatch(array $data): HoneyBatch
    {
        if ((float) ($data['quantity_kg'] ?? 0) <= 0) {
            throw ValidationException::withMessages([
                'quantity_kg' => 'Količina meda u šarži mora biti veća od 0 kg.',
            ]);
        }

        return HoneyBatch::create([
            'batch_code' => $data['batch_code'],
            'honey_type' => $data['honey_type'],
            'apiary_location' => $data['apiary_location'],
            'harvested_at' => $data['harvested_at'],
            'quantity_kg' => round((float) $data['quantity_kg'], 2),
            'status' => $data['status'] ?? 'available',
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createProductFromBatch(HoneyBatch $batch, array $data): Product
    {
        if ($batch->status === 'depleted' || (float) $batch->quantity_kg <= 0) {
            throw ValidationException::withMessages([
                'honey_batch_id' => 'Nije moguće kreirati proizvod iz iscrpljene šarže meda.',
            ]);
        }

        $weightGrams = (int) ($data['weight_grams'] ?? 0);
        $stockQuantity = (int) ($data['stock_quantity'] ?? 0);

        if ($weightGrams <= 0 || $stockQuantity < 0) {
            throw ValidationException::withMessages([
                'product' => 'Težina mora biti veća od 0 g, a zaliha ne može biti negativna.',
            ]);
        }

        $neededKg = round(($weightGrams * $stockQuantity) / 1000, 2);

        return DB::transaction(function () use ($batch, $data, $weightGrams, $stockQuantity, $neededKg) {
            $lockedBatch = HoneyBatch::lockForUpdate()->findOrFail($batch->id);

            if ($neededKg > (float) $lockedBatch->quantity_kg) {
                throw ValidationException::withMessages([
                    'stock_quantity' => "Šarža {$lockedBatch->batch_code} nema dovoljno meda ({$lockedBatch->quantity_kg} kg dostupno, potrebno {$neededKg} kg).",
                ]);
            }

            $product = Product::create([
                'honey_batch_id' => $lockedBatch->id,
                'name' => $data['name'],
                'weight_grams' => $weightGrams,
                'price' => round((float) $data['price'], 2),
                'stock_quantity' => $stockQuantity,
                'is_active' => $data['is_active'] ?? true,
            ]);

            $remainingKg = round((float) $lockedBatch->quantity_kg - $neededKg, 2);
            $lockedBatch->update([
                'quantity_kg' => $remainingKg,
                'status' => $remainingKg === 0.0 ? 'depleted' : $lockedBatch->status,
            ]);

            return $product->load('honeyBatch');
        });
    }
}
