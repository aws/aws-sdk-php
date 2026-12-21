<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

/**
 * <p>An expression on an attribute of type <code>BOOLEAN</code>.</p>
 */
/** @internal */
final readonly class ContactAttributeExpressionBooleanExpression extends ContactAttributeExpression
{
    public function __construct(public ContactAttributeBooleanExpression $value) {}

    public function getMemberIndex(): int
    {
        return 2;
    }

    public function tag(): string
    {
        return 'BooleanExpression';
    }

    public function value(): ContactAttributeBooleanExpression
    {
        return $this->value;
    }
}
