<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

final readonly class HistoryEntry
{
    public function __construct(
        public string $input,
        public string $commandClass,
        public RobotState $before,
        public RobotState $after,
        public bool $changed,
        public ?string $output,
    ) {
    }
}
