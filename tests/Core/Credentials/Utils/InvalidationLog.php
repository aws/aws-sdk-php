<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Utils;

use Smithy\Auth\IdentityInterface;

/**
 * Shared record of the resolvers that received an invalidation, in order.
 */
final class InvalidationLog
{
    /** @var list<string> */
    public array $names = [];

    /** @var list<IdentityInterface> */
    public array $identities = [];
}
