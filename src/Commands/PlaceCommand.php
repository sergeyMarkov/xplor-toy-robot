<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Commands;

use Xplor\ToyRobot\Direction;
use Xplor\ToyRobot\Position;
use Xplor\ToyRobot\Robot;

final readonly class PlaceCommand implements RobotCommand
{
    public function __construct(
        private Position $position,
        private Direction $direction,
    ) {
    }

    public function execute(Robot $robot): void
    {
        $robot->place($this->position, $this->direction);
    }
}
