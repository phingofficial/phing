<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Calc.php';

class CalcTest extends TestCase
{
    public function testPositive(): void
    {
        $this->assertSame('positive', (new Calc())->sign(3));
    }

    public function testZero(): void
    {
        $this->assertSame('zero', (new Calc())->sign(0));
    }
}
