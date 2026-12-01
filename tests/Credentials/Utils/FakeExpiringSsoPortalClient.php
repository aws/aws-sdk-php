<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials\Utils;

use Aws\Services\Sso\Input\GetRoleCredentialsRequest;
use Aws\Services\Sso\Output\GetRoleCredentialsResponse;
use Aws\Services\Sso\Shape\RoleCredentials;

/**
 * SSO portal client fake whose first response expires after 120 seconds
 * and whose later responses last an hour.
 */
final class FakeExpiringSsoPortalClient
{
    /**
     * Bound to the caller's array, so the test reads each recorded request.
     *
     * @var list<GetRoleCredentialsRequest>
     */
    public array $requests;

    private int $callCount = 0;

    /**
     * @param list<GetRoleCredentialsRequest> $requests
     */
    public function __construct(array &$requests)
    {
        $this->requests =& $requests;
    }

    public function getRoleCredentials(
        GetRoleCredentialsRequest $request
    ): GetRoleCredentialsResponse
    {
        $this->requests[] = $request;
        $this->callCount++;

        return new GetRoleCredentialsResponse(
            roleCredentials: new RoleCredentials(
                expiration: (time() + ($this->callCount === 1 ? 120 : 3600)) * 1000,
                accessKeyId: $this->callCount === 1 ? 'FIRST' : 'SECOND',
                secretAccessKey: 'SECRET',
                sessionToken: 'TOKEN',
            ),
        );
    }
}
