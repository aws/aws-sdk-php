<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

/*
 * Writes the seed corpus for the config-file-parser target from the
 * configuration-file specification cases.
 *
 * Usage: php fuzz/seed.php
 */
$dir = __DIR__ . '/corpus/config-file-parser';
if (!is_dir($dir) && !mkdir($dir, 0777, true)) {
    fwrite(STDERR, "Could not create {$dir}\n");
    exit(1);
}

$count = 0;
$fixtures = [
    'config-file-parser-tests.json',
    'config-file-standardizer-tests.json',
];
foreach ($fixtures as $fixture) {
    $suite = json_decode(
        (string) file_get_contents(
            __DIR__ . '/../tests/Core/Config/fixtures/' . $fixture
        ),
        true
    );
    foreach ($suite['tests'] as $index => $case) {
        foreach (['configFile' => "\x00", 'credentialsFile' => "\x01"] as $key => $selector) {
            if (!isset($case['input'][$key])) {
                continue;
            }

            $name = basename($fixture, '.json') . "-{$index}-{$key}";
            file_put_contents("{$dir}/{$name}", $selector . $case['input'][$key]);
            ++$count;
        }
    }
}

echo "config-file-parser: {$count} seeds\n";
