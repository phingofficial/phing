<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\TestCase;

class OutcomesTest extends TestCase
{
    public static function pairs(): array
    {
        return ['named' => [1, 1], [2, 2]];
    }

    public function testPass(): void
    {
        $this->assertTrue(true);
    }

    public function testFail(): void
    {
        $this->assertSame('expected', 'actual');
    }

    public function testError(): void
    {
        throw new RuntimeException('boom');
    }

    public function testIncomplete(): void
    {
        $this->markTestIncomplete('not done');
    }

    public function testSkipped(): void
    {
        $this->markTestSkipped('later');
    }

    public function testRisky(): void
    {
    }

    public function testWarning(): void
    {
        trigger_error('careful', E_USER_WARNING);
        $this->assertTrue(true);
    }

    #[DataProvider('pairs')]
    public function testProvided(int $a, int $b): void
    {
        $this->assertSame($a, $b);
    }

    #[Depends('testFail')]
    public function testDependsOnFailure(): void
    {
        $this->assertTrue(true);
    }
}

class SetUpBeforeClassErrorTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        throw new RuntimeException('setUpBeforeClass failed');
    }

    public function testNeverRuns(): void
    {
        $this->assertTrue(true);
    }
}
