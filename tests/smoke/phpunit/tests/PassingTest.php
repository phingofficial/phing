<?php

use PHPUnit\Framework\TestCase;

class PassingTest extends TestCase
{
    public function testPass(): void
    {
        $this->assertTrue(true);
    }
}
