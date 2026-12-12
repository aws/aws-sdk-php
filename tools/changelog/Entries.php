<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tools\Changelog;

/**
 * The entry files in a .changes/nextrelease directory, which exists only
 * while unreleased entries do, and the .changes/<version> file that holds
 * them once released.
 *
 * @internal
 */
final class Entries
{
    /** Holds one file per released version, named by the version. */
    public const RELEASES = '.changes';

    public const DIRECTORY = self::RELEASES . '/nextrelease';

    /**
     * Reads every file in the directory. Only .json entry files may be
     * there: any other file and any subdirectory is an error.
     *
     * @return array{entries: array<string, Entry>, errors: list<string>}
     *     The valid entries keyed by file name, and one line for each
     *     invalid file.
     */
    public static function load(string $directory, Packages $packages): array
    {
        $entries = [];
        $errors = [];
        $names = \is_dir($directory) ? \array_diff(\scandir($directory) ?: [], ['.', '..']) : [];
        \sort($names);

        foreach ($names as $name) {
            $file = \rtrim($directory, '/') . '/' . $name;
            if (\is_dir($file)) {
                $errors[] = self::DIRECTORY . "/{$name}: subdirectories are not allowed";
            } elseif (!\str_ends_with($name, '.json')) {
                $errors[] = self::DIRECTORY . "/{$name}: only .json entry files are allowed";
            } else {
                try {
                    $entries[$name] = Entry::fromJson((string) \file_get_contents($file), $packages->names());
                } catch (\InvalidArgumentException $exception) {
                    $errors[] = "{$name}: {$exception->getMessage()}";
                }
            }
        }

        return ['entries' => $entries, 'errors' => $errors];
    }

    /**
     * Lists the entry files a branch adds, compared with a base ref.
     *
     * A file that the branch only changes or deletes does not count.
     *
     * @return list<string>|null File names relative to the repository root,
     *     or null when git cannot list them.
     */
    public static function added(string $root, string $base): ?array
    {
        $added = [];
        \exec(
            'git -C ' . \escapeshellarg($root) . ' diff --name-only --diff-filter=A '
                . \escapeshellarg($base . '...HEAD') . ' -- ' . \escapeshellarg(self::DIRECTORY . '/*.json')
                . ' 2>/dev/null',
            $added,
            $status
        );

        return $status === 0 ? $added : null;
    }

    /**
     * Turns a branch name into an entry file name.
     */
    public static function fileName(string $branch): string
    {
        $slug = \trim((string) \preg_replace('/[^A-Za-z0-9._-]+/', '-', $branch), '-.');

        return ($slug === '' ? 'change' : $slug) . '.json';
    }

    /**
     * The JSON text of an entry file.
     *
     * @param list<string> $packages
     */
    public static function encode(string $type, array $packages, string $description): string
    {
        return \json_encode(
            ['type' => $type, 'packages' => $packages, 'description' => $description],
            \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR
        ) . "\n";
    }

    /**
     * The JSON text of a release file: the array of its entries.
     *
     * @param list<Entry> $entries
     */
    public static function encodeRelease(array $entries): string
    {
        $list = [];
        foreach ($entries as $entry) {
            $list[] = ['type' => $entry->type, 'packages' => $entry->packages, 'description' => $entry->description];
        }

        return \json_encode(
            $list,
            \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR
        ) . "\n";
    }
}
