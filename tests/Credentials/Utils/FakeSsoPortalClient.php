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
 * SSO portal client fake that records role-credentials requests and
 * returns the configured credentials.
 */
final class FakeSsoPortalClient
{
    /**
     * Bound to the caller's array, so the test reads each recorded request.
     *
     * @var list<GetRoleCredentialsRequest>
     */
    public array $requests;

    /**
     * @param list<GetRoleCredentialsRequest> $requests
     */
    public function __construct(
        private readonly string $accessKeyId,
        private readonly string $secretAccessKey,
        private readonly string $sessionToken,
        array &$requests = []
    ) {
        $this->requests =& $requests;
    }

    public function getRoleCredentials(
        GetRoleCredentialsRequest $request
    ): GetRoleCredentialsResponse
    {
        $this->requests[] = $request;

        return new GetRoleCredentialsResponse(
            roleCredentials: new RoleCredentials(
                expiration: (time() + 3600) * 1000,
                accessKeyId: $this->accessKeyId,
                secretAccessKey: $this->secretAccessKey,
                sessionToken: $this->sessionToken,
            ),
        );
    }
}
