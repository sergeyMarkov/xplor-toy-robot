<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Tests;

use PHPUnit\Framework\TestCase;
use Xplor\ToyRobot\Direction;
use Xplor\ToyRobot\HardWallStrategy;
use Xplor\ToyRobot\Position;
use Xplor\ToyRobot\Robot;
use Xplor\ToyRobot\Table;

final class RobotTest extends TestCase
{
    public function testRobotStartsUnplaced(): void
    {
        $robot = new Robot(new Table(5, 5, new HardWallStrategy(5, 5)));

        self::assertFalse($robot->isPlaced());
        self::assertNull($robot->report());
    }

    public function testValidPlacementUpdatesReport(): void
    {
        $robot = new Robot(new Table(5, 5, new HardWallStrategy(5, 5)));

        self::assertTrue($robot->place(new Position(1, 2), Direction::EAST));
        self::assertSame('1,2,EAST', $robot->report());
    }

    public function testInvalidPlacementIsIgnored(): void
    {
        $robot = new Robot(new Table(5, 5, new HardWallStrategy(5, 5)));

        self::assertFalse($robot->place(new Position(5, 5), Direction::NORTH));
        self::assertNull($robot->report());
    }

    public function testMoveAdvancesWithinBounds(): void
    {
        $robot = new Robot(new Table(5, 5, new HardWallStrategy(5, 5)));
        $robot->place(new Position(0, 0), Direction::NORTH);

        $robot->move();

        self::assertSame('0,1,NORTH', $robot->report());
    }

    public function testMoveThatWouldFallOffTableIsIgnored(): void
    {
        $robot = new Robot(new Table(5, 5, new HardWallStrategy(5, 5)));
        $robot->place(new Position(0, 4), Direction::NORTH);

        $robot->move();

        self::assertSame('0,4,NORTH', $robot->report());
    }

    public function testLeftAndRightRotateWithoutMoving(): void
    {
        $robot = new Robot(new Table(5, 5, new HardWallStrategy(5, 5)));
        $robot->place(new Position(2, 2), Direction::NORTH);

        $robot->left();
        self::assertSame('2,2,WEST', $robot->report());

        $robot->right();
        $robot->right();
        self::assertSame('2,2,EAST', $robot->report());
    }
}
