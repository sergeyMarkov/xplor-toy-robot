<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Commands;

use Xplor\ToyRobot\Robot;

interface ReportingCommand
{
    public function report(Robot $robot): ?string;
}
