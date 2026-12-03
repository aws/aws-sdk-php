<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

/**
 * <p>The Amazon Resource Name (ARN) of an Amazon Web Services managed policy or a customer managed policy
         that
 * is attached to an IAM user, group, or role. Wildcard characters are supported in
         the resource name portion
 * of the ARN to match multiple managed policies: use at most one
         <code>*</code> (matches any sequence of
 * characters, including none), and any number of
         <code>?</code> (each matches exactly one character).</p>
    
 * <p>For more information about ARNs, see <a
 * href="https://docs.aws.amazon.com/general/latest/gr/aws-arns-and-namespaces.html">Amazon Resource Names (ARNs)</a> in
 * the <i>Amazon Web Services General Reference</i>.</p>
 */
/** @internal */
final readonly class PolicyIdentifierPolicyArn extends PolicyIdentifier
{
    public function __construct(public string $value) {}

    public function getMemberIndex(): int
    {
        return 1;
    }

    public function tag(): string
    {
        return 'PolicyArn';
    }

    public function value(): string
    {
        return $this->value;
    }
}
