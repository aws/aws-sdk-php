#!/usr/bin/env php
<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

use Aws\Tools\Changelog\Entries;
use Aws\Tools\Changelog\MaintainerLabel;

require __DIR__ . '/bootstrap.php';

/*
 * Validates the entry files. A missing .changes/nextrelease directory means
 * there are none. With --base=REF the pull request must also add
 * an entry file since REF, unless it carries the no-changelog label and the
 * label was applied by a maintainer. The label is read from PR_LABELS (a
 * comma separated list); the maintainer check uses GITHUB_TOKEN,
 * GITHUB_REPOSITORY and PR_NUMBER.
 */
const SKIP_LABEL = 'no-changelog';

$options = \getopt('', ['base:']);
if ($options === false || (\array_slice($argv, 1) !== [] && !isset($options['base']))) {
    changelogFail('Usage: php tools/changelog/check.php [--base=REF]', 2);
}

$root = \dirname(__DIR__, 2);
$loaded = Entries::load($root . '/' . Entries::DIRECTORY, changelogPackages($root));
$errors = $loaded['errors'];

$base = $options['base'] ?? null;
if (\is_string($base)) {
    $labels = \array_map('trim', \explode(',', (string) \getenv('PR_LABELS')));
    $added = [];
    \exec(
        'git -C ' . \escapeshellarg($root) . ' diff --name-only --diff-filter=A '
            . \escapeshellarg($base . '...HEAD') . ' -- ' . \escapeshellarg(Entries::DIRECTORY . '/*.json'),
        $added,
        $status
    );
    if ($status !== 0) {
        changelogFail("Cannot list the files added since {$base}.");
    }

    if ($added === []) {
        $skipped = \in_array(SKIP_LABEL, $labels, true) && (new MaintainerLabel(
            static function (string $path): mixed {
                $context = \stream_context_create(['http' => [
                    'header' => "Authorization: Bearer " . \getenv('GITHUB_TOKEN') . "\r\n"
                        . "Accept: application/vnd.github+json\r\nUser-Agent: changelog-check\r\n",
                    'ignore_errors' => false,
                    'timeout' => 30
                ]]);

                return \json_decode(
                    (string) \file_get_contents('https://api.github.com' . $path, false, $context),
                    true,
                    512,
                    \JSON_THROW_ON_ERROR
                );
            }
        ))->isAppliedByMaintainer((string) \getenv('GITHUB_REPOSITORY'), (int) \getenv('PR_NUMBER'), SKIP_LABEL);

        if (!$skipped) {
            $errors[] = 'This pull request adds no file to ' . Entries::DIRECTORY . '. Run `composer changelog:add`,'
                . ' or ask a maintainer to add the ' . SKIP_LABEL . ' label.';
        }
    }
}

if ($errors !== []) {
    changelogFail(\implode("\n", $errors));
}

echo 'Changelog entries are valid (' . \count($loaded['entries']) . ' found).' . "\n";
