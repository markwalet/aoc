<?php

namespace Tests\Year2026;

use App\Support\Inputs\CharMap;
use App\Support\Navigation\Direction;
use App\Support\Vectors\Vector2;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class Day3Test extends TestCase
{
    #[Test]
    public function it_can_solve_day_3(): void
    {
        $map = $this->map();

        $this->assertEquals(382, $this->countSquares($map));
        $this->assertEquals(1865, $this->countSquares($map, true));
    }

    private function countSquares(CharMap $map, bool $rotating = false)
    {
        $squareCount = 0;
        for ($i = 0; $i < $map->height - 1; $i++) {
            for ($j = 0; $j < $map->width - 1; $j++) {
                $location = new Vector2($j, $i);
                $maxSize = min($map->width - $location->x, $map->height - $location->y);
                for ($s = 1; $s < $maxSize; $s++) {
                    foreach ($this->getSquares($location, $s, $rotating) as $locs) {
                        foreach ($locs as $loc) {
                            if ($map->get($loc) !== '#') {
                                continue 2;
                            }
                        }
                        $squareCount++;
                    }
                }
            }
        }

        return $squareCount;
    }

    private function getSquares(Vector2 $start, int $size, bool $rotating)
    {
        $a = $start->add(new Vector2(0, 0));
        $b = $start->add(Direction::RIGHT, $size);
        $c = $b->add(Direction::DOWN, $size);
        $d = $c->add(Direction::LEFT, $size);

        yield [$a, $b, $c, $d];

        if ($rotating) {
            for ($i = 0; $i < $size - 1; $i++) {
                $a->move(Direction::RIGHT);
                $b->move(Direction::DOWN);
                $c->move(Direction::LEFT);
                $d->move(Direction::UP);

                yield [$a, $b, $c, $d];
            }
        }
    }
}
