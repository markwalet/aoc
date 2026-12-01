<?php

namespace Tests\Year2026;

use Illuminate\Support\Collection;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

class Day1Test extends TestCase
{
    #[Test]
    public function it_can_solve_day_1a(): void
    {
        $answer = $this->lines()
            ->groupBy(fn ($v) => $v)
            ->map(fn ($d) => count($d))
            ->sortDesc()
            ->keys()
            ->take(3)
            ->reduce(fn ($k, $v) => $k * $v, 1);

        $this->assertEquals(66505852, $answer);
    }

    #[Test]
    public function it_can_solve_day_1b(): void
    {
        $answer = $this->lines()
            ->groupBy(fn ($v) => $v)
            ->map(fn ($d) => count($d))
            ->sort()
            ->keys()
            ->take(3)
            ->reduce(fn ($k, $v) => $k * $v, 1);

        $this->assertEquals(192262290, $answer);
    }
}
