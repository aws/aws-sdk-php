<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

use Aws\Fuzz\Harness\Target;

// A target that fails on chosen inputs, for the Target tests.
Target::register(
    get_defined_vars(),
    static function (string $input): void {
        match ($input) {
            'allowed' => throw new RuntimeException('documented'),
            'bad' => throw new LogicException('unexpected'),
            'warn' => trigger_error('careless', E_USER_WARNING),
            default => null,
        };
    },
    [RuntimeException::class],
    maxLen: 64
);
