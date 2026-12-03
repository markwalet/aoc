<?php

namespace Tests\Year2026;

use Generator;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class Day2Test extends TestCase
{
    #[Test]
    public function it_can_solve_day_1(): void
    {
        $path = $this->puzzleInput();
        $this->assertEquals(3960, $this->length($path));
        $this->assertEquals(6445, $this->maxLength($path));
    }

    private function maxLength(string $path): int
    {
        $colors = 'rvbgyo';
        $newPath = '';
        foreach (str_split($colors) as $char) {
            $newPath .= str_repeat($char, substr_count($path, $char));
        }

        return $this->length($newPath);
    }

    private function length(string $path): int
    {
        $colors = str_split('roygbv');
        $cursor = 0;
        $length = 0;
        for ($i = 0; $i < strlen($path); $i++) {
            do {
                $length++;
                $cursor++;
                if ($cursor >= count($colors)) {
                    $cursor = 0;
                }
            } while ($colors[$cursor] !== $path[$i]);
        }

        return $length;
    }
}
