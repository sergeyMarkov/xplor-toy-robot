<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Debug;

final class ConsoleDebugOutputWriter implements DebugOutputWriter
{
    public function write(string $content): void
    {
        // Keep debug output separate from REPORT outputs (stdout).
        fwrite(STDERR, $content);
    }
}

