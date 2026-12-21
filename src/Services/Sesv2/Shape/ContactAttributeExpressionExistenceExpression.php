<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

/**
 * <p>An expression that tests whether a contact has an attribute, for an attribute of any
            type.</p>
 */
/** @internal */
final readonly class ContactAttributeExpressionExistenceExpression extends ContactAttributeExpression
{
    public function __construct(public ContactAttributeExistenceExpression $value) {}

    public function getMemberIndex(): int
    {
        return 4;
    }

    public function tag(): string
    {
        return 'ExistenceExpression';
    }

    public function value(): ContactAttributeExistenceExpression
    {
        return $this->value;
    }
}
