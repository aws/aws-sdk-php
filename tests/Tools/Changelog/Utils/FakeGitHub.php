<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Tools\Changelog\Utils;

/**
 * Answers GitHub API paths from a fixed map and records the paths asked.
 */
final class FakeGitHub
{
    /** @var list<string> */
    public array $requests = [];

    /**
     * @param array<string, mixed> $responses Decoded response by exact path.
     *     A \Throwable value is thrown instead of returned.
     */
    public function __construct(private readonly array $responses) {}

    public function __invoke(string $path): mixed
    {
        $this->requests[] = $path;
        $response = $this->responses[$path] ?? new \RuntimeException("Unexpected {$path}");
        if ($response instanceof \Throwable) {
            throw $response;
        }

        return $response;
    }
}
