<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso\Exception;

use Aws\Core\Exception\AwsException;
use Smithy\Core\Exception\ErrorFault;

/**
 * Base exception for all Sso service errors.
 *
 * Catch this to handle any error from the Sso service,
 * whether modeled or unmodeled.
 */
class SsoException extends AwsException
{
    /**
     * Create an unmodeled Sso error from AWS error metadata.
     */
    public static function fromAwsError(
        string $message,
        ErrorFault $fault,
        ?\Throwable $previous,
        ?string $awsErrorCode,
        ?string $requestId,
        ?int $httpStatusCode
    ): self
    {
        return new self(
            message: $message,
            fault: $fault,
            previous: $previous,
            awsErrorCode: $awsErrorCode,
            requestId: $requestId,
            httpStatusCode: $httpStatusCode
        );
    }
}
