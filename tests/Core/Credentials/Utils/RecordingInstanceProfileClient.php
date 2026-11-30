<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Utils;

use Aws\Core\Credentials\Provider\InstanceProfileClientInterface;

/**
 * Instance metadata client that answers each path through a callback and
 * records the paths it was asked for.
 */
final class RecordingInstanceProfileClient implements InstanceProfileClientInterface
{
    /** @var list<string> */
    public array $calls = [];

    /** @var \Closure(string): string */
    private readonly \Closure $responder;

    /**
     * @param callable(string): string $responder Returns the body for a path,
     *     or throws to simulate an error response.
     */
    public function __construct(callable $responder)
    {
        $this->responder = $responder(...);
    }

    public function get(string $path): string
    {
        $this->calls[] = $path;

        return ($this->responder)($path);
    }
}
