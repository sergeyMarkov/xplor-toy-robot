<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

use InvalidArgumentException;

final readonly class HardWallStrategy implements BoundaryStrategy
{
    public function __construct(
        private int $width,
        private int $height,
    ) {
        if ($width < 1 || $height < 1) {
            throw new InvalidArgumentException('Boundary dimensions must be positive integers.');
        }
    }

    public function allows(Position $position): bool
    {
        return $position->x >= 0
            && $position->x < $this->width
            && $position->y >= 0
            && $position->y < $this->height;
    }
}