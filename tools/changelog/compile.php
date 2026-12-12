#!/usr/bin/env php
<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

use Aws\Tools\Changelog\Changelog;
use Aws\Tools\Changelog\Entries;
use Aws\Tools\Changelog\Entry;

require __DIR__ . '/bootstrap.php';

/*
 * Merges the pending entries into .changes/<version>, writes them into
 * CHANGELOG.md and into the CHANGELOG.md of each package they name, then
 * deletes the entry files and the nextrelease directory. The package files
 * sit inside the package directory, so the split carries them along.
 */
$version = $argv[1] ?? '';
if (\count($argv) !== 2 || \preg_match('/^\d+\.\d+\.\d+(-[0-9A-Za-z.]+)?$/', $version) !== 1) {
    changelogFail('Usage: php tools/changelog/compile.php <version>   e.g. 0.1.0-RC.9', 2);
}

$root = \dirname(__DIR__, 2);
$packages = changelogPackages($root);
$loaded = Entries::load($root . '/' . Entries::DIRECTORY, $packages);
if ($loaded['errors'] !== []) {
    changelogFail(\implode("\n", $loaded['errors']));
}

if ($loaded['entries'] === []) {
    changelogFail('No entries in ' . Entries::DIRECTORY . '.');
}

$release = $root . '/' . Entries::RELEASES . '/' . $version;
if (\file_exists($release)) {
    changelogFail(Entries::RELEASES . "/{$version} already exists.");
}

$entries = \array_values($loaded['entries']);
$date = \gmdate('Y-m-d');
$targets = [$root . '/CHANGELOG.md' => Changelog::section($version, $date, $entries)];
foreach ($packages->names() as $name) {
    $affecting = \array_values(\array_filter($entries, static fn(Entry $entry): bool => $entry->affects($name)));
    if ($affecting !== []) {
        $targets[$root . '/' . $packages->directory($name) . '/CHANGELOG.md']
            = Changelog::section($version, $date, $affecting, $name);
    }
}

// Check every file before writing any of them.
$texts = [];
foreach ($targets as $path => $section) {
    if (!\is_dir(\dirname($path))) {
        changelogFail(\dirname($path) . ' does not exist.');
    }

    $existing = \is_file($path) ? (string) \file_get_contents($path) : '';
    if (Changelog::hasVersion($existing, $version)) {
        changelogFail(\substr($path, \strlen($root) + 1) . " already has a section for {$version}.");
    }

    $texts[$path] = Changelog::prepend($existing, $section);
}

\file_put_contents($release, Entries::encodeRelease($entries));
echo 'Wrote ' . Entries::RELEASES . "/{$version}\n";

foreach ($texts as $path => $text) {
    \file_put_contents($path, $text);
    echo 'Updated ' . \substr($path, \strlen($root) + 1) . "\n";
}

foreach (\array_keys($loaded['entries']) as $file) {
    \unlink($root . '/' . Entries::DIRECTORY . '/' . $file);
}

if (!\rmdir($root . '/' . Entries::DIRECTORY)) {
    changelogFail('Cannot remove ' . Entries::DIRECTORY . '; it holds files that are not entries.');
}

echo 'Removed ' . \count($loaded['entries']) . ' entry files and ' . Entries::DIRECTORY . ".\n";
