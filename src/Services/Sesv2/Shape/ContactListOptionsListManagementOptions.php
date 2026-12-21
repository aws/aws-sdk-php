<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

/**
 * <p>The contact list, and optionally the topic, to apply to emails that you send using the
            configuration
 * set.</p>
 */
/** @internal */
final readonly class ContactListOptionsListManagementOptions extends ContactListOptions
{
    public function __construct(public ConfigurationSetListManagementOptions $value) {}

    public function getMemberIndex(): int
    {
        return 1;
    }

    public function tag(): string
    {
        return 'ListManagementOptions';
    }

    public function value(): ConfigurationSetListManagementOptions
    {
        return $this->value;
    }
}
