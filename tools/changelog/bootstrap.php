<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

// Lets the scripts in this directory run without `composer install`.
\spl_autoload_register(static function (string $class): void {
    $prefix = 'Aws\\Tools\\Changelog\\';
    if (\str_starts_with($class, $prefix)) {
        require __DIR__ . '/' . \substr($class, \strlen($prefix)) . '.php';
    }
});

/**
 * Prints a message to standard error and exits with a failure status.
 */
function changelogFail(string $message, int $status = 1): never
{
    \fwrite(STDERR, $message . "\n");

    exit($status);
}

/**
 * The split packages of this repository.
 */
function changelogPackages(string $root): \Aws\Tools\Changelog\Packages
{
    return \Aws\Tools\Changelog\Packages::fromMap((string) \file_get_contents($root . '/tools/split/packages.map'));
}
