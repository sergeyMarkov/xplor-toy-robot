<?php

declare(strict_types=1);

namespace Xplor\ToyRobot;

use Dotenv\Dotenv;

final class AppConfigLoader
{
    private const DEFAULT_TABLE_SIZE = 5;
    private const MAX_TABLE_SIZE = 100;
    private const DEFAULT_DEBUG_OUTPUT = 'console';
    private const MAX_FILE_LINES = 10;

    public function load(string $projectRoot): AppConfig
    {
        Dotenv::createImmutable($projectRoot)->safeLoad();

        $width = filter_var($_ENV['TABLE_WIDTH'] ?? null, FILTER_VALIDATE_INT);
        $height = filter_var($_ENV['TABLE_HEIGHT'] ?? null, FILTER_VALIDATE_INT);
        $debug = filter_var($_ENV['DEBUG'] ?? false, FILTER_VALIDATE_BOOL);
        $debugOutput = strtolower(trim((string) ($_ENV['DEBUG_OUTPUT'] ?? self::DEFAULT_DEBUG_OUTPUT)));
        return new AppConfig(
            $debug,
            in_array($debugOutput, ['console', 'file'], true)
                ? $debugOutput
                : self::DEFAULT_DEBUG_OUTPUT,
            is_int($width) && $width >= 1 && $width <= self::MAX_TABLE_SIZE ? $width : self::DEFAULT_TABLE_SIZE,
            is_int($height) && $height >= 1 && $height <= self::MAX_TABLE_SIZE ? $height : self::DEFAULT_TABLE_SIZE,
            self::MAX_FILE_LINES,
        );
    }
}
