<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

/**
 * <p>An expression on an attribute of type <code>DATE</code>.</p>
 */
/** @internal */
final readonly class ContactAttributeExpressionDateExpression extends ContactAttributeExpression
{
    public function __construct(public ContactAttributeDateExpression $value) {}

    public function getMemberIndex(): int
    {
        return 3;
    }

    public function tag(): string
    {
        return 'DateExpression';
    }

    public function value(): ContactAttributeDateExpression
    {
        return $this->value;
    }
}
