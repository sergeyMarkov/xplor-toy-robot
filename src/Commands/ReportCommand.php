<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Commands;

use Xplor\ToyRobot\Robot;

final class ReportCommand implements ReportingCommand
{
    public function report(Robot $robot): ?string
    {
        return $robot->report();
    }
}
