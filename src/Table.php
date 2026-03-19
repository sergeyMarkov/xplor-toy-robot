<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

use InvalidArgumentException;

final readonly class Table
{
    private BoundaryStrategy $boundaryStrategy;

    public function __construct(
        public int $width = 5,
        public int $height = 5,
        ?BoundaryStrategy $boundaryStrategy = null,
    ) {
        if ($width < 1 || $height < 1) {
            throw new InvalidArgumentException('Table dimensions must be positive integers.');
        }

        $this->boundaryStrategy = $boundaryStrategy ?? new HardWallStrategy($width, $height);
    }

    public function contains(Position $position): bool
    {
        return $this->boundaryStrategy->allows($position);
    }
}
