<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

final class HistoryTableRenderer
{
    /**
     * @param list<HistoryEntry> $history
     */
    public function render(array $history): string
    {
        if ($history === []) {
            return '(no history)';
        }

        $headers = ['Command', 'Changed', 'Before', 'After', 'Output'];
        $rows = array_map(
            fn (HistoryEntry $entry): array => [
                $entry->input,
                $entry->changed ? 'yes' : '',
                $this->formatRobotState($entry->before),
                $this->formatRobotState($entry->after),
                $entry->output ?? '',
            ],
            $history,
        );

        $widths = array_map(
            static function (int $columnIndex) use ($headers, $rows): int {
                $values = array_column($rows, $columnIndex);
                $values[] = $headers[$columnIndex];

                // Width is computed from the longest cell in the column (including the header).
                return max(array_map('strlen', $values));
            },
            array_keys($headers),
        );

        $separator = '+' . implode('+', array_map(
            static fn (int $width): string => str_repeat('-', $width + 2),
            $widths,
        )) . '+';

        $lines = [
            $separator,
            $this->formatTableRow($headers, $widths),
            $separator,
        ];

        foreach ($rows as $row) {
            $lines[] = $this->formatTableRow($row, $widths);
        }

        $lines[] = $separator;

        return implode(PHP_EOL, $lines);
    }

    /**
     * @param list<string> $row
     * @param list<int> $widths
     */
    private function formatTableRow(array $row, array $widths): string
    {
        $cells = [];

        foreach ($row as $index => $value) {
            $cells[] = ' ' . str_pad($value, $widths[$index]) . ' ';
        }

        return '|' . implode('|', $cells) . '|';
    }

    private function formatRobotState(RobotState $state): string
    {
        if (! $state->isPlaced()) {
            return 'unplaced';
        }

        return sprintf(
            '%d,%d,%s',
            $state->position->x,
            $state->position->y,
            $state->direction->value,
        );
    }
}
