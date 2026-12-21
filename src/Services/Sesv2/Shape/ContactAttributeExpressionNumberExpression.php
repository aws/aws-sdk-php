<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

/**
 * <p>An expression on an attribute of type <code>NUMBER</code>.</p>
 */
/** @internal */
final readonly class ContactAttributeExpressionNumberExpression extends ContactAttributeExpression
{
    public function __construct(public ContactAttributeNumberExpression $value) {}

    public function getMemberIndex(): int
    {
        return 1;
    }

    public function tag(): string
    {
        return 'NumberExpression';
    }

    public function value(): ContactAttributeNumberExpression
    {
        return $this->value;
    }
}
