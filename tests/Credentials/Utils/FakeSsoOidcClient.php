<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials\Utils;

use Aws\Services\SsoOidc\Input\CreateTokenRequest;
use Aws\Services\SsoOidc\Output\CreateTokenResponse;

/**
 * SSO OIDC client fake that records token requests and returns a fixed
 * token, or throws when `$failureMessage` is set.
 */
final class FakeSsoOidcClient
{
    /**
     * Bound to the caller's array, so the test reads each recorded request.
     *
     * @var list<CreateTokenRequest>
     */
    public array $requests;

    /**
     * @param list<CreateTokenRequest> $requests
     */
    public function __construct(
        array &$requests = [],
        private readonly ?string $failureMessage = null
    ) {
        $this->requests =& $requests;
    }

    public function createToken(CreateTokenRequest $request): CreateTokenResponse
    {
        if ($this->failureMessage !== null) {
            throw new \LogicException($this->failureMessage);
        }

        $this->requests[] = $request;

        return new CreateTokenResponse(
            expiresIn: 3600,
            accessToken: 'NEW-TOKEN',
            tokenType: 'Bearer',
            refreshToken: 'NEW-REFRESH',
        );
    }
}
