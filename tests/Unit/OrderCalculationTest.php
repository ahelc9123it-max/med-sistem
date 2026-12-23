<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class OrderCalculationTest extends TestCase
{
    public function test_calculates_order_total_from_items(): void
    {
        $items = [
            ['price' => 850.0, 'quantity' => 2],
            ['price' => 1200.0, 'quantity' => 1],
        ];

        $total = array_reduce(
            $items,
            fn (float $carry, array $item): float => $carry + ($item['price'] * $item['quantity']),
            0.0
        );

        $this->assertSame(2900.0, $total);
    }
}
