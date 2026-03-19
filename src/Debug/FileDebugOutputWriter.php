<?php

declare(strict_types=1);

namespace Xplor\ToyRobot\Debug;

use RuntimeException;

final readonly class FileDebugOutputWriter implements DebugOutputWriter
{
    public function __construct(
        private string $path,
    ) {
    }

    public function write(string $content): void
    {
        $targetDir = dirname($this->path);

        if (! is_dir($targetDir)) {
            // Best-effort directory creation for debug output; fail later if the write still cannot happen.
            mkdir($targetDir, 0777, true);
        }

        $result = file_put_contents($this->path, $content);

        if ($result === false) {
            throw new RuntimeException(sprintf('Failed to write debug output to "%s".', $this->path));
        }
    }
}
