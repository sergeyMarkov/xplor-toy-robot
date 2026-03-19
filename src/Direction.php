<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

enum Direction: string
{
    case NORTH = 'NORTH';
    case EAST = 'EAST';
    case SOUTH = 'SOUTH';
    case WEST = 'WEST';

    public function turnLeft(): self
    {
        return match ($this) {
            self::NORTH => self::WEST,
            self::WEST => self::SOUTH,
            self::SOUTH => self::EAST,
            self::EAST => self::NORTH,
        };
    }

    public function turnRight(): self
    {
        return match ($this) {
            self::NORTH => self::EAST,
            self::EAST => self::SOUTH,
            self::SOUTH => self::WEST,
            self::WEST => self::NORTH,
        };
    }

    /**
     * @return array{0:int,1:int}
     */
    public function forwardOffset(): array
    {
        return match ($this) {
            self::NORTH => [0, 1],
            self::EAST => [1, 0],
            self::SOUTH => [0, -1],
            self::WEST => [-1, 0],
        };
    }
}
