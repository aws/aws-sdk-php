<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Utils;

/**
 * Build the zip of a small Python Lambda function in memory.
 *
 * The handler is `index.handler`. It returns the event with an `echo` key
 * added, prints one log line, and raises an error when the event has
 * `"fail": true`.
 */
final class LambdaZip
{
    public const HANDLER = 'index.handler';

    public const RUNTIME = 'python3.12';

    private const SOURCE = <<<'PY'
        def handler(event, context):
            print("aws-sdk-php-v4-integ log line")
            if isinstance(event, dict) and event.get("fail"):
                raise ValueError("aws-sdk-php-v4-integ failure")
            return {"echo": event}

        PY;

    private function __construct() {}

    /**
     * Return the bytes of the zip file.
     */
    public static function bytes(): string
    {
        $path = \tempnam(\sys_get_temp_dir(), 'aws-integ-zip-');
        if ($path === false) {
            throw new \RuntimeException('Could not create a temporary file.');
        }

        try {
            $zip = new \ZipArchive();
            if ($zip->open($path, \ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Could not open the zip file.');
            }
            $zip->addFromString('index.py', self::SOURCE);
            $zip->close();

            $bytes = \file_get_contents($path);
            if ($bytes === false) {
                throw new \RuntimeException('Could not read the zip file.');
            }

            return $bytes;
        } finally {
            if (\is_file($path)) {
                \unlink($path);
            }
        }
    }
}
