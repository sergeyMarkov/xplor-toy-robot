<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

final readonly class Position
{
    public function __construct(
        public int $x,
        public int $y,
    ) {
    }

    public function movedBy(int $deltaX, int $deltaY): self
    {
        return new self($this->x + $deltaX, $this->y + $deltaY);
    }
}
