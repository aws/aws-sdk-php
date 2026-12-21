<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

/**
 * <p>The Amazon Web Services Private CA certificate authority of the X.509 signer.</p>
 */
/** @internal */
final readonly class WorkloadIdentityOutboundSignerConfigurationX509 extends WorkloadIdentityOutboundSignerConfiguration
{
    public function __construct(public WorkloadIdentityPrivateCa $value) {}

    public function getMemberIndex(): int
    {
        return 0;
    }

    public function tag(): string
    {
        return 'X509';
    }

    public function value(): WorkloadIdentityPrivateCa
    {
        return $this->value;
    }
}
