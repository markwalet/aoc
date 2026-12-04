<?php

namespace Tests\Year2026;

use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

class Day4Test extends TestCase
{
    #[Test]
    public function it_can_solve_day_4_example(): void
    {
        $this->assertEquals(1, $this->minimumInstructions('o?o??o'));
        $this->assertEquals(5, $this->minimumInstructions('o??v???y'));
        $this->assertEquals(4, $this->minimumInstructions('??bg?v??'));
    }

    #[Test]
    public function it_can_solve_day_4(): void
    {
        $lines = $this->lines();

        $this->assertEquals(7897, $lines->sum(fn (string $line) => $this->minimumInstructions($line)));
        $this->assertEquals(1589, $this->minimumInstructions($lines->implode('')));
    }

    private function minimumInstructions(string $string): int
    {
        for ($i = 1; $i <= strlen($string); $i++) {
            $map = array_fill(0, $i, null);

            for ($j = 0; $j < strlen($string); $j++) {
                if ($string[$j] === '?') {
                    continue;
                }
                if ($map[$j % $i] === null || $map[$j % $i] === $string[$j]) {
                    $map[$j % $i] = $string[$j];
                } else {
                    continue(2);
                }
            }

            return $i;
        }

        throw new RuntimeException("could not find solution for $string");
    }
}
