<?php

namespace Tests\Unit;

use App\Models\Order;
use PHPUnit\Framework\TestCase;

class OrderTransitionTest extends TestCase
{
    public function test_valid_transitions(): void
    {
        $this->assertTrue(Order::canTransition('pending', 'confirmed'));
        $this->assertTrue(Order::canTransition('confirmed', 'preparing'));
        $this->assertTrue(Order::canTransition('preparing', 'delivering'));
        $this->assertTrue(Order::canTransition('delivering', 'completed'));
        $this->assertTrue(Order::canTransition('pending', 'cancelled'));
    }

    public function test_invalid_transitions(): void
    {
        $this->assertFalse(Order::canTransition('pending', 'completed'));
        $this->assertFalse(Order::canTransition('pending', 'delivering'));
        $this->assertFalse(Order::canTransition('completed', 'cancelled'));
        $this->assertFalse(Order::canTransition('cancelled', 'pending'));
        $this->assertFalse(Order::canTransition('delivering', 'cancelled'));
        $this->assertFalse(Order::canTransition('unknown', 'pending'));
    }
}
