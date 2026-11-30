<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials\Utils;

use Aws\Services\Sts\Input\AssumeRoleWithWebIdentityRequest;
use Aws\Services\Sts\Output\AssumeRoleWithWebIdentityResponse;

/**
 * STS client fake that records web identity requests.
 *
 * The response closure receives the request and the 1-based call number.
 */
final class FakeWebIdentityStsClient
{
    /**
     * Bound to the caller's array, so the test reads each recorded request.
     *
     * @var list<AssumeRoleWithWebIdentityRequest>
     */
    public array $requests;

    private int $calls = 0;

    /**
     * @param list<AssumeRoleWithWebIdentityRequest> $requests
     * @param \Closure(AssumeRoleWithWebIdentityRequest, int): AssumeRoleWithWebIdentityResponse $respond
     */
    public function __construct(
        array &$requests,
        private readonly \Closure $respond
    ) {
        $this->requests =& $requests;
    }

    public function assumeRoleWithWebIdentity(
        AssumeRoleWithWebIdentityRequest $request
    ): AssumeRoleWithWebIdentityResponse
    {
        $this->requests[] = $request;

        return ($this->respond)($request, ++$this->calls);
    }
}
