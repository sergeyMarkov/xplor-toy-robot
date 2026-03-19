<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Commands;

use Xplor\ToyRobot\Robot;

final class RightCommand implements RobotCommand
{
    public function execute(Robot $robot): void
    {
        $robot->right();
    }
}
