<?php

namespace Tests\Year2026;

use App\Support\Inputs\CharMap;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class Day3Test extends TestCase
{
    #[Test]
    public function it_can_solve_day_3(): void
    {
        $map = $this->map();

        $this->assertEquals(382, $this->countSquares($map));
    }

    private function countSquares(CharMap $map, bool $rotating = false)
    {
        $squareCount = 0;
        for ($i = 0; $i < $map->height - 1; $i++) {
            for ($j = 0; $j < $map->width - 1; $j++) {
                if ($map->get($i, $j) === '#') {
                    $maxSize = min($map->width - $j, $map->height - $i);
                    for ($s = 1; $s < $maxSize; $s++) {
                        if ($map->get($i, $j + $s) === '#'
                            && $map->get($i + $s, $j) === '#'
                            && $map->get($i + $s, $j + $s) === '#') {
                            $squareCount++;
                        }
                    }
                }
            }
        }

        return $squareCount;
    }
}
