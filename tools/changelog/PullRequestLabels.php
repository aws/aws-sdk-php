<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tools\Changelog;

/**
 * Reads the labels a pull request carries right now from the GitHub issue
 * labels endpoint, so a re-run sees labels added after the run began.
 *
 * @internal
 */
final class PullRequestLabels
{
    private const PAGE_SIZE = 100;

    /**
     * @param \Closure(string): mixed $get Returns the decoded JSON response
     *     for a GitHub API path, or throws when the request fails.
     */
    public function __construct(private readonly \Closure $get) {}

    /**
     * True when the pull request currently has the label. Any failed or
     * malformed response is false.
     */
    public function has(string $repository, int $pullRequest, string $label): bool
    {
        try {
            for ($page = 1;; $page++) {
                $labels = ($this->get)(
                    "/repos/{$repository}/issues/{$pullRequest}/labels?per_page=" . self::PAGE_SIZE . "&page={$page}"
                );
                if (!\is_array($labels)) {
                    return false;
                }

                foreach ($labels as $current) {
                    if (\is_array($current) && ($current['name'] ?? null) === $label) {
                        return true;
                    }
                }

                if (\count($labels) < self::PAGE_SIZE) {
                    return false;
                }
            }
        } catch (\Throwable) {
            return false;
        }
    }
}
