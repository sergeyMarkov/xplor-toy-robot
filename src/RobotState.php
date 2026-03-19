<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

final readonly class RobotState
{
    public function __construct(
        public ?Position $position,
        public ?Direction $direction,
    ) {
    }

    public function isPlaced(): bool
    {
        return $this->position !== null && $this->direction !== null;
    }

    public function equals(self $other): bool
    {
        return $this->position == $other->position
            && $this->direction === $other->direction;
    }
}
