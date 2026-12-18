<?php

namespace Database\Seeders;

use App\Models\HoneyBatch;
use Illuminate\Database\Seeder;

class HoneyBatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HoneyBatch::factory()->count(5)->create();
    }
}
