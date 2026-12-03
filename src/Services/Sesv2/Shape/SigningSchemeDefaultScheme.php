<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

/**
 * <p>Use the default signing behavior. When you select this option, Amazon SES API v2 doesn't add an
            S/MIME
 * signature to messages sent with the configuration set.</p>
 */
/** @internal */
final readonly class SigningSchemeDefaultScheme extends SigningScheme
{
    public function __construct(public DefaultSigningScheme $value) {}

    public function getMemberIndex(): int
    {
        return 0;
    }

    public function tag(): string
    {
        return 'DefaultScheme';
    }

    public function value(): DefaultSigningScheme
    {
        return $this->value;
    }
}
