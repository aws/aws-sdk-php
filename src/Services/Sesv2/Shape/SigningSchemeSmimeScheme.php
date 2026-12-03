<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

/**
 * <p>Sign messages sent with the configuration set using S/MIME. For signing to apply, the
            email identity
 * used to send a message must have an active S/MIME certificate
            association.</p>
 */
/** @internal */
final readonly class SigningSchemeSmimeScheme extends SigningScheme
{
    public function __construct(public SmimeSigningScheme $value) {}

    public function getMemberIndex(): int
    {
        return 1;
    }

    public function tag(): string
    {
        return 'SmimeScheme';
    }

    public function value(): SmimeSigningScheme
    {
        return $this->value;
    }
}
