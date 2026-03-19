<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

final class Robot
{
    private ?Position $position = null;
    private ?Direction $direction = null;

    public function __construct(
        private readonly Table $table,
    ) {
    }

    public function isPlaced(): bool
    {
        return $this->position !== null && $this->direction !== null;
    }

    public function place(Position $position, Direction $direction): bool
    {
        // PLACE is the only way to enter a "ready" state. Invalid placements are ignored.
        if (! $this->table->contains($position)) {
            return false;
        }

        $this->position = $position;
        $this->direction = $direction;

        return true;
    }

    public function move(): void
    {
        // Per brief: ignore all movement commands until the robot is placed.
        if (! $this->isPlaced()) {
            return;
        }

        [$deltaX, $deltaY] = $this->direction->forwardOffset();
        $nextPosition = $this->position->movedBy($deltaX, $deltaY);

        // Hard-wall behavior: attempted moves off the table are ignored (robot stays in place).
        if ($this->table->contains($nextPosition)) {
            $this->position = $nextPosition;
        }
    }

    public function left(): void
    {
        if (! $this->isPlaced()) {
            return;
        }

        $this->direction = $this->direction->turnLeft();
    }

    public function right(): void
    {
        if (! $this->isPlaced()) {
            return;
        }

        $this->direction = $this->direction->turnRight();
    }

    public function report(): ?string
    {
        if (! $this->isPlaced()) {
            return null;
        }

        return sprintf('%d,%d,%s', $this->position->x, $this->position->y, $this->direction->value);
    }

    public function snapshot(): RobotState
    {
        return new RobotState($this->position, $this->direction);
    }
}
