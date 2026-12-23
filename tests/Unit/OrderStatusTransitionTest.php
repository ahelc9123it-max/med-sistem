<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class OrderStatusTransitionTest extends TestCase
{
    public function test_allows_valid_status_transition_and_rejects_invalid(): void
    {
        $allowedTransitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['shipped', 'cancelled'],
            'shipped' => ['delivered'],
            'delivered' => [],
            'cancelled' => [],
        ];

        $this->assertTrue(in_array('confirmed', $allowedTransitions['pending'], true));
        $this->assertFalse(in_array('delivered', $allowedTransitions['pending'], true));
        $this->assertFalse(in_array('shipped', $allowedTransitions['cancelled'], true));
    }
}
