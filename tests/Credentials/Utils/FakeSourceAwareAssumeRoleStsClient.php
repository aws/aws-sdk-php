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
use Smithy\Auth\Aws\AwsCredentials;

/**
 * STS client fake that records each assume-role request together with
 * the source credentials the client was built with.
 */
final class FakeSourceAwareAssumeRoleStsClient
{
    /**
     * Bound to the caller's array, so the test reads each recorded request.
     *
     * @var list<array{sourceKey: string, sessionToken: ?string, request: AssumeRoleRequest}>
     */
    public array $requests;

    /**
     * @param list<array{sourceKey: string, sessionToken: ?string, request: AssumeRoleRequest}> $requests
     */
    public function __construct(
        array &$requests,
        private readonly AwsCredentials $sourceCredentials
    ) {
        $this->requests =& $requests;
    }

    public function assumeRole(AssumeRoleRequest $request): AssumeRoleResponse
    {
        $this->requests[] = [
            'sourceKey' => $this->sourceCredentials->getAccessKeyId(),
            'sessionToken' => $this->sourceCredentials->getSessionToken(),
            'request' => $request,
        ];

        return new AssumeRoleResponse(
            credentials: new Credentials(
                accessKeyId: 'ASSUMED',
                secretAccessKey: 'SECRET',
                sessionToken: 'TOKEN',
                expiration: (float) (time() + 3600),
            ),
        );
    }
}
