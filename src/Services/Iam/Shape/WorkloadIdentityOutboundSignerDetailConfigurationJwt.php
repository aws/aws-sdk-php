<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

/**
 * <p>The IAM-managed signing key of the signer. Set when <code>SignerType</code> is
            <code>JWT</code>.</p>
 */
/** @internal */
final readonly class WorkloadIdentityOutboundSignerDetailConfigurationJwt extends WorkloadIdentityOutboundSignerDetailConfiguration
{
    public function __construct(public WorkloadIdentityJwtSignerConfiguration $value) {}

    public function getMemberIndex(): int
    {
        return 1;
    }

    public function tag(): string
    {
        return 'Jwt';
    }

    public function value(): WorkloadIdentityJwtSignerConfiguration
    {
        return $this->value;
    }
}
