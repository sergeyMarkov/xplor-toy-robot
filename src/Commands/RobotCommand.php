<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Commands;

use Xplor\ToyRobot\Robot;

interface RobotCommand
{
    public function execute(Robot $robot): void;
}
