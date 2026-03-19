<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

use Xplor\ToyRobot\Commands\ReportingCommand;
use Xplor\ToyRobot\Commands\RobotCommand;

final class Simulator
{
    /**
     * Execution audit trail, primarily used for DEBUG output.
     *
     * We store this in the simulator (application layer) rather than the robot (domain layer)
     * to keep the domain model focused on behavior/state, not logging concerns.
     *
     * @var list<HistoryEntry>
     */
    private array $history = [];

    public function __construct(
        private readonly Robot $robot,
        private readonly CommandParser $commandParser,
    ) {
    }

    /**
     * Processes a full input payload and returns the ordered REPORT outputs.
     *
     * The input may contain blank/unknown lines; those are ignored rather than treated as errors,
     * matching the coding-challenge expectation of being forgiving to input noise.
     *
     * @return list<string>
     */
    public function process(string $input): array
    {
        $reports = [];
        $lines = preg_split('/\R/', $input) ?: [];

        foreach ($lines as $line) {
            $report = $this->processLine($line);

            if ($report !== null) {
                $reports[] = $report;
            }
        }

        return $reports;
    }

    public function processLine(string $line): ?string
    {
        $command = $this->commandParser->parse($line);

        if ($command === null) {
            return null;
        }

        // Snapshots allow us to compute "changed?" without encoding that concern into each command.
        $before = $this->robot->snapshot();

        if ($command instanceof RobotCommand) {
            $command->execute($this->robot);
        }

        $output = $command instanceof ReportingCommand
            ? $command->report($this->robot)
            : null;

        $after = $this->robot->snapshot();

        $this->history[] = new HistoryEntry(
            // Keep the original input readable in debug output.
            trim($line),
            $command::class,
            $before,
            $after,
            ! $before->equals($after),
            $output,
        );

        return $output;
    }

    /**
     * @return list<HistoryEntry>
     */
    public function history(): array
    {
        return $this->history;
    }
}
