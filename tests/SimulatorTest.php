<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Tests;

use PHPUnit\Framework\TestCase;
use Xplor\ToyRobot\CommandParser;
use Xplor\ToyRobot\Commands\MoveCommand;
use Xplor\ToyRobot\Commands\ReportCommand;
use Xplor\ToyRobot\HardWallStrategy;
use Xplor\ToyRobot\Robot;
use Xplor\ToyRobot\Simulator;
use Xplor\ToyRobot\Table;

final class SimulatorTest extends TestCase
{
    public function testExampleScenarioA(): void
    {
        $simulator = $this->createSimulator();
        $reports = $simulator->process($this->fixture('example-scenario-a.txt'));

        self::assertSame(['0,1,NORTH'], $reports);
    }

    public function testExampleScenarioB(): void
    {
        $simulator = $this->createSimulator();
        $reports = $simulator->process($this->fixture('example-scenario-b.txt'));

        self::assertSame(['0,0,WEST'], $reports);
    }

    public function testExampleScenarioC(): void
    {
        $simulator = $this->createSimulator();
        $reports = $simulator->process($this->fixture('example-scenario-c.txt'));

        self::assertSame(['3,3,NORTH'], $reports);
    }

    public function testCommandsAreIgnoredBeforeFirstValidPlacement(): void
    {
        $simulator = $this->createSimulator();
        $reports = $simulator->process($this->fixture('ignore-until-place.txt'));

        self::assertSame(['0,1,NORTH'], $reports);
    }

    public function testInvalidAndMalformedCommandsAreSafelyIgnored(): void
    {
        $simulator = $this->createSimulator();
        $reports = $simulator->process($this->fixture('invalid-commands.txt'));

        self::assertSame(['0,1,NORTH'], $reports);
    }

    public function testRepeatedPlaceResetsRobotState(): void
    {
        $simulator = $this->createSimulator();
        $reports = $simulator->process($this->fixture('repeated-place.txt'));

        self::assertSame(['3,4,WEST'], $reports);
    }

    public function testWhitespaceAroundPlaceArgumentsIsAccepted(): void
    {
        $simulator = $this->createSimulator();
        $reports = $simulator->process($this->fixture('whitespace-place.txt'));

        self::assertSame(['1,2,WEST'], $reports);
    }

    public function testHistoryStoresSnapshotsForStateChanges(): void
    {
        $simulator = $this->createSimulator();
        $simulator->process($this->fixture('history-state-changes.txt'));

        $history = $simulator->history();

        self::assertCount(3, $history);
        self::assertTrue($history[0]->changed);
        self::assertFalse($history[0]->before->isPlaced());
        self::assertTrue($history[0]->after->isPlaced());
        self::assertSame(MoveCommand::class, $history[1]->commandClass);
        self::assertSame('0,1,NORTH', $history[2]->output);
        self::assertSame(ReportCommand::class, $history[2]->commandClass);
        self::assertFalse($history[2]->changed);
    }

    public function testIgnoredCommandIsRecordedAsUnchangedHistoryEntry(): void
    {
        $simulator = $this->createSimulator();
        $simulator->process($this->fixture('history-ignored-command.txt'));

        $history = $simulator->history();

        self::assertCount(1, $history);
        self::assertSame('MOVE', $history[0]->input);
        self::assertSame(MoveCommand::class, $history[0]->commandClass);
        self::assertFalse($history[0]->changed);
        self::assertFalse($history[0]->before->isPlaced());
        self::assertFalse($history[0]->after->isPlaced());
        self::assertNull($history[0]->output);
    }

    private function createSimulator(): Simulator
    {
        $table = new Table(5, 5, new HardWallStrategy(5, 5));

        return new Simulator(new Robot($table), new CommandParser());
    }

    private function fixture(string $filename): string
    {
        $path = __DIR__ . '/Fixtures/simulator/' . $filename;
        $contents = file_get_contents($path);

        self::assertNotFalse($contents, sprintf('Failed to read fixture file "%s".', $path));

        return $contents;
    }
}
