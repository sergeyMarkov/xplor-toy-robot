<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Commands;

use Xplor\ToyRobot\Robot;

final class LeftCommand implements RobotCommand
{
    public function execute(Robot $robot): void
    {
        $robot->left();
    }
}
