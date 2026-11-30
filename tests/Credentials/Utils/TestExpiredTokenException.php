<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Credentials\Utils;

/**
 * Error that reports the STS ExpiredToken query error code.
 */
final class TestExpiredTokenException extends \RuntimeException
{
    public const AWS_QUERY_ERROR_CODE = 'ExpiredToken';
}
