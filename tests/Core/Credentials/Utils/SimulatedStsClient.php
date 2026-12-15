<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Utils;

use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Services\Sts\Output\AssumeRoleResponse;
use Aws\Services\Sts\Shape\AssumedRoleUser;
use Aws\Services\Sts\Shape\Credentials;

/**
 * STS client that answers AssumeRole with a canned `stsResponse` and records
 * the role ARN of each call.
 */
final class SimulatedStsClient
{
    /**
     * @param array<string, mixed>|null $response
     * @param list<string> $roleArns Bound to the caller's array.
     */
    public function __construct(
        private readonly ?array $response,
        private array &$roleArns
    ) {}

    public function assumeRole(AssumeRoleRequest $request): AssumeRoleResponse
    {
        $this->roleArns[] = (string) $request->roleArn;
        $response = $this->response ?? ['error' => 'no stsResponse configured'];
        if (isset($response['error'])) {
            throw new \RuntimeException((string) $response['error']);
        }

        return new AssumeRoleResponse(
            credentials: new Credentials(
                accessKeyId: (string) $response['accessKeyId'],
                secretAccessKey: (string) $response['secretAccessKey'],
                sessionToken: (string) $response['sessionToken'],
                expiration: (float) (time() + 3600),
            ),
            assumedRoleUser: new AssumedRoleUser(
                assumedRoleId: 'AROA:session',
                arn: 'arn:aws:sts::' . ($response['accountId'] ?? '') . ':assumed-role/role/session',
            ),
        );
    }
}
