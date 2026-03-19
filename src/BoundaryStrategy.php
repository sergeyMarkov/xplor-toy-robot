<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

interface BoundaryStrategy
{
    public function allows(Position $position): bool;
}