<?php

declare(strict_types=1);

use Xplor\ToyRobot\AppConfigLoader;
use Xplor\ToyRobot\AppConfig;
use Xplor\ToyRobot\CommandParser;
use Xplor\ToyRobot\Debug\ConsoleDebugOutputWriter;
use Xplor\ToyRobot\Debug\FileDebugOutputWriter;
use Xplor\ToyRobot\HistoryTableRenderer;
use Xplor\ToyRobot\Robot;
use Xplor\ToyRobot\Simulator;
use Xplor\ToyRobot\Table;

require dirname(__DIR__) . '/vendor/autoload.php';

$inputFilePath = resolveInputFilePath($argv);

if ($inputFilePath === null) {
    // This CLI intentionally requires a file path as its first argument.
    fwrite(STDERR, "Input file is required (use: php bin/toy-robot.php path/to/input.txt)." . PHP_EOL);
    exit(1);
}
$config = (new AppConfigLoader())->load(dirname(__DIR__));
$input = loadInput($argv, $config);

$table = new Table($config->tableWidth, $config->tableHeight);
$simulator = new Simulator(new Robot($table), new CommandParser());

foreach ($simulator->process($input) as $report) {
    echo $report . PHP_EOL;
}

if ($config->debug) {
    if ($config->debugOutput === 'file') {
        // For file output we make the path deterministic from the input filename.
        // This avoids requiring additional configuration and keeps runs self-contained/reproducible.
        $debugOutputWriter = new FileDebugOutputWriter(deriveDebugOutputPathFromInputFile($inputFilePath));
    } else {
        $debugOutputWriter = new ConsoleDebugOutputWriter();
    }

    $debugOutputWriter->write(
        'Debug history:' . PHP_EOL
        . (new HistoryTableRenderer())->render($simulator->history())
        . PHP_EOL
    );
}

function loadInput(array $arguments, AppConfig $config): string
{
    if (! isset($arguments[1])) {
        fwrite(STDERR, "Input file is required (use: php bin/toy-robot.php path/to/input.txt)." . PHP_EOL);
        exit(1);
    }

    $path = $arguments[1];

    if (! is_file($path) || ! is_readable($path)) {
        fwrite(STDERR, sprintf("Input file '%s' could not be read." . PHP_EOL, $path));
        exit(1);
    }

    $contents = '';
    $lineCount = 0;

    $file = new SplFileObject($path, 'r');

    while (($line = $file->fgets()) !== false) {
        // SplFileObject can yield a final empty read at EOF; ignore it to avoid off-by-one line counting.
        if ($line === '' && $file->eof()) {
            break;
        }

        $lineCount++;

        if ($lineCount > $config->maxFileLines) {
            // Challenge inputs are small; we enforce a cap to avoid accidentally processing huge files.
            // For genuinely large inputs, a streaming design (process line-by-line) would be the next step.
            fwrite(
                STDERR,
                sprintf("Input file '%s' has more than %d lines; aborting." . PHP_EOL, $path, $config->maxFileLines),
            );
            exit(1);
        }

        $contents .= $line;
    }

    return $contents;
}

function resolveInputFilePath(array $arguments): ?string
{
    if (! isset($arguments[1])) {
        return null;
    }

    $path = $arguments[1];

    if (! is_file($path) || ! is_readable($path)) {
        return null;
    }

    return $path;
}

function deriveDebugOutputPathFromInputFile(string $inputFilePath): string
{
    $dir = dirname($inputFilePath);
    $base = pathinfo($inputFilePath, PATHINFO_FILENAME);

    // Keep debug artifacts grouped, and avoid polluting the examples folder root.
    return $dir . '/debug/' . $base . '_debug.txt';
}
