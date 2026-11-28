<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Utils;

use Smithy\Http\Message\Stream;

/**
 * A temporary file of a given size, filled with the letter "a".
 *
 * Call {@see self::remove()} in a `finally` block.
 */
final class TempFile
{
    private const CHUNK = 1024 * 1024;

    private function __construct(
        public readonly string $path,
        public readonly int $size
    ) {}

    /**
     * Create the file under the system temp directory.
     */
    public static function create(int $size): self
    {
        $path = \tempnam(\sys_get_temp_dir(), 'aws-integ-');
        if ($path === false) {
            throw new \RuntimeException('Could not create a temporary file.');
        }

        $file = new self($path, $size);
        try {
            $handle = \fopen($path, 'wb');
            if ($handle === false) {
                throw new \RuntimeException('Could not open the temporary file.');
            }
            for ($left = $size; $left > 0; $left -= self::CHUNK) {
                \fwrite($handle, \str_repeat('a', \min($left, self::CHUNK)));
            }
            \fclose($handle);
        } catch (\Throwable $e) {
            $file->remove();
            throw $e;
        }

        return $file;
    }

    /**
     * Open the file as a request body stream.
     */
    public function open(): Stream
    {
        $handle = \fopen($this->path, 'rb');
        if ($handle === false) {
            throw new \RuntimeException('Could not open the temporary file.');
        }

        return new Stream($handle);
    }

    /**
     * Delete the file. Safe to call more than once.
     */
    public function remove(): void
    {
        if (\is_file($this->path)) {
            \unlink($this->path);
        }
    }
}
