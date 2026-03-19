<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

final readonly class AppConfig
{
    public function __construct(
        public bool $debug,
        public string $debugOutput,
        public int $tableWidth,
        public int $tableHeight,
        public int $maxFileLines,
    ) {
    }
}
