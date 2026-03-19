<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

use Xplor\ToyRobot\Commands\LeftCommand;
use Xplor\ToyRobot\Commands\MoveCommand;
use Xplor\ToyRobot\Commands\PlaceCommand;
use Xplor\ToyRobot\Commands\ReportingCommand;
use Xplor\ToyRobot\Commands\ReportCommand;
use Xplor\ToyRobot\Commands\RobotCommand;
use Xplor\ToyRobot\Commands\RightCommand;

final class CommandParser
{
    /**
     * Parses one raw line into a command object.
     *
     * Design choice: invalid/unknown commands return null (ignored by the simulator).
     * This keeps input handling permissive and makes the simulator loop side-effect free
     * for malformed lines.
     */
    public function parse(string $line): RobotCommand|ReportingCommand|null
    {
        $line = trim($line);

        if ($line === '') {
            return null;
        }

        // PLACE is the only command with arguments. We accept surrounding whitespace and case-insensitivity,
        // but keep the direction set strict to avoid ambiguous parsing.
        if (preg_match('/^PLACE\s+(-?\d+)\s*,\s*(-?\d+)\s*,\s*(NORTH|EAST|SOUTH|WEST)$/i', $line, $matches) === 1) {
            return new PlaceCommand(
                new Position((int) $matches[1], (int) $matches[2]),
                Direction::from(strtoupper($matches[3])),
            );
        }

        // Non-parameter commands are normalized to upper-case for a simple match.
        $normalized = strtoupper($line);

        return match ($normalized) {
            'MOVE' => new MoveCommand(),
            'LEFT' => new LeftCommand(),
            'RIGHT' => new RightCommand(),
            'REPORT' => new ReportCommand(),
            default => null,
        };
    }
}
