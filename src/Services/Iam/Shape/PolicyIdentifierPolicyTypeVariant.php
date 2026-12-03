<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

/**
 * <p>The policy type to identify. All policies of the specified type are matched.</p>
 */
/** @internal */
final readonly class PolicyIdentifierPolicyTypeVariant extends PolicyIdentifier
{
    public function __construct(public PolicyIdentifierPolicyType $value) {}

    public function getMemberIndex(): int
    {
        return 0;
    }

    public function tag(): string
    {
        return 'PolicyType';
    }

    public function value(): PolicyIdentifierPolicyType
    {
        return $this->value;
    }
}
