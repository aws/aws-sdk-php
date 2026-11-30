<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials\Utils;

use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Services\Sts\Output\AssumeRoleResponse;
use Aws\Services\Sts\Shape\Credentials;

/**
 * STS client fake that records assume-role requests.
 *
 * The credentials in each response come from the constructor values, or
 * from `$accessKeyIdFor` when the access key depends on the request.
 */
final class FakeAssumeRoleStsClient
{
    /**
     * Bound to the caller's array, so the test reads each recorded request.
     *
     * @var list<AssumeRoleRequest>
     */
    public array $requests;

    /**
     * @param list<AssumeRoleRequest> $requests
     * @param (\Closure(AssumeRoleRequest): string)|null $accessKeyIdFor
     */
    public function __construct(
        array &$requests,
        private readonly string $accessKeyId = 'ASSUMED',
        private readonly string $secretAccessKey = 'SECRET',
        private readonly string $sessionToken = 'TOKEN',
        private readonly ?\Closure $accessKeyIdFor = null
    ) {
        $this->requests =& $requests;
    }

    public function assumeRole(AssumeRoleRequest $request): AssumeRoleResponse
    {
        $this->requests[] = $request;

        return new AssumeRoleResponse(
            credentials: new Credentials(
                accessKeyId: $this->accessKeyIdFor !== null
                    ? ($this->accessKeyIdFor)($request)
                    : $this->accessKeyId,
                secretAccessKey: $this->secretAccessKey,
                sessionToken: $this->sessionToken,
                expiration: (float) (time() + 3600),
            ),
        );
    }
}
