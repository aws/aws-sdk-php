<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

/**
 * <p>An inline policy identifier consisting of a policy name and the entity it is attached
         to. Wildcard
 * characters (<code>*</code> and <code>?</code>) in the entity name can match
         multiple entities.</p>
 */
/** @internal */
final readonly class PolicyIdentifierInlinePolicyIdentifier extends PolicyIdentifier
{
    public function __construct(public InlinePolicyIdentifierType $value) {}

    public function getMemberIndex(): int
    {
        return 2;
    }

    public function tag(): string
    {
        return 'InlinePolicyIdentifier';
    }

    public function value(): InlinePolicyIdentifierType
    {
        return $this->value;
    }
}
