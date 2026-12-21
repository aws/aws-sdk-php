<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

/**
 * <p>An expression on an attribute of type <code>STRING</code>.</p>
 */
/** @internal */
final readonly class ContactAttributeExpressionStringExpression extends ContactAttributeExpression
{
    public function __construct(public ContactAttributeStringExpression $value) {}

    public function getMemberIndex(): int
    {
        return 0;
    }

    public function tag(): string
    {
        return 'StringExpression';
    }

    public function value(): ContactAttributeStringExpression
    {
        return $this->value;
    }
}
