#!/usr/bin/env php
<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

use Aws\Tools\Changelog\Entries;
use Aws\Tools\Changelog\Entry;

require __DIR__ . '/bootstrap.php';

$usage = "Usage: php tools/changelog/add.php [--type=TYPE] [--packages=a,b] [--description=TEXT] [--name=FILE]\n"
    . "Missing values are asked for. The file name defaults to the current branch name.\n";
$options = \getopt('', ['type:', 'packages:', 'description:', 'name:', 'help']);
if ($options === false || isset($options['help'])) {
    changelogFail($usage, 2);
}

$root = \dirname(__DIR__, 2);
$packages = changelogPackages($root);
$ask = static function (string $question): string {
    \fwrite(STDERR, $question . ' ');

    return \trim((string) \fgets(STDIN));
};
$option = static fn(string $name): ?string => isset($options[$name]) && \is_string($options[$name])
    ? $options[$name]
    : null;

$type = $option('type') ?? $ask('Type (' . \implode(', ', \array_keys(Entry::TYPES)) . '):');
$chosen = $option('packages')
    ?? $ask('Packages, comma separated (' . \implode(', ', $packages->names()) . ', or *):');
$description = $option('description') ?? $ask('Description:');
$branch = \shell_exec('git -C ' . \escapeshellarg($root) . ' branch --show-current 2>/dev/null');
$name = $option('name') ?? \trim((string) $branch);
if ($name === '') {
    changelogFail('No branch name to use for the file name. Pass --name=FILE.', 2);
}

$list = \array_values(\array_filter(\array_map('trim', \explode(',', $chosen)), static fn(string $p): bool => $p !== ''));
$json = Entries::encode($type, $list, $description);

try {
    Entry::fromJson($json, $packages->names());
} catch (\InvalidArgumentException $exception) {
    changelogFail('Invalid entry: ' . $exception->getMessage());
}

$file = $root . '/' . Entries::DIRECTORY . '/' . Entries::fileName($name);
if (!\is_dir(\dirname($file)) && !\mkdir(\dirname($file), 0777, true)) {
    changelogFail('Cannot create ' . \dirname($file));
}

\file_put_contents($file, $json);
echo 'Wrote ' . \substr($file, \strlen($root) + 1) . "\n";
