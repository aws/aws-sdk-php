<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

/**
 * <p>Specifies that Amazon SES applies no contact list or topic to emails that you send using
            the
 * configuration set.</p>
 */
/** @internal */
final readonly class ContactListOptionsNoContactListOptions extends ContactListOptions
{
    public function __construct(public NoContactListOptions $value) {}

    public function getMemberIndex(): int
    {
        return 0;
    }

    public function tag(): string
    {
        return 'NoContactListOptions';
    }

    public function value(): NoContactListOptions
    {
        return $this->value;
    }
}
