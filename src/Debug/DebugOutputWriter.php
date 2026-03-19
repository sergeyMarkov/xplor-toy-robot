<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Debug;

interface DebugOutputWriter
{
    public function write(string $content): void;
}
