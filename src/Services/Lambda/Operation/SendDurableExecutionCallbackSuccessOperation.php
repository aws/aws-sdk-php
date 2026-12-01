<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\CallbackTimeoutException;
use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\KMSAccessDeniedException;
use Aws\Services\Lambda\Exception\KMSDisabledException;
use Aws\Services\Lambda\Exception\KMSInvalidStateException;
use Aws\Services\Lambda\Exception\KMSNotFoundException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Input\SendDurableExecutionCallbackSuccessRequest;
use Aws\Services\Lambda\Output\SendDurableExecutionCallbackSuccessResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Sends a successful completion response for a callback operation in a durable execution. Use this API when an external
 * system has successfully completed a callback operation.
 */
final class SendDurableExecutionCallbackSuccessOperation implements OperationInterface
{
    public const NAME = 'SendDurableExecutionCallbackSuccess';
    public const ID = 'com.amazonaws.lambda#SendDurableExecutionCallbackSuccess';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = SendDurableExecutionCallbackSuccessRequest::class;
    public const OUTPUT_CLASS = SendDurableExecutionCallbackSuccessResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.lambda#CallbackTimeoutException' => 'com.amazonaws.lambda#CallbackTimeoutException',
        'CallbackTimeoutException' => 'com.amazonaws.lambda#CallbackTimeoutException',
        'com.amazonaws.lambda#InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'com.amazonaws.lambda#KMSAccessDeniedException' => 'com.amazonaws.lambda#KMSAccessDeniedException',
        'KMSAccessDeniedException' => 'com.amazonaws.lambda#KMSAccessDeniedException',
        'com.amazonaws.lambda#KMSDisabledException' => 'com.amazonaws.lambda#KMSDisabledException',
        'KMSDisabledException' => 'com.amazonaws.lambda#KMSDisabledException',
        'com.amazonaws.lambda#KMSInvalidStateException' => 'com.amazonaws.lambda#KMSInvalidStateException',
        'KMSInvalidStateException' => 'com.amazonaws.lambda#KMSInvalidStateException',
        'com.amazonaws.lambda#KMSNotFoundException' => 'com.amazonaws.lambda#KMSNotFoundException',
        'KMSNotFoundException' => 'com.amazonaws.lambda#KMSNotFoundException',
        'com.amazonaws.lambda#ResourceNotFoundException' => 'com.amazonaws.lambda#ResourceNotFoundException',
        'ResourceNotFoundException' => 'com.amazonaws.lambda#ResourceNotFoundException',
        'com.amazonaws.lambda#ServiceException' => 'com.amazonaws.lambda#ServiceException',
        'ServiceException' => 'com.amazonaws.lambda#ServiceException',
        'com.amazonaws.lambda#TooManyRequestsException' => 'com.amazonaws.lambda#TooManyRequestsException',
        'TooManyRequestsException' => 'com.amazonaws.lambda#TooManyRequestsException'
    ];

    private static ?self $INSTANCE = null;
    private static ?Schema $SCHEMA = null;

    public static function instance(): self
    {
        return self::$INSTANCE ??= new self();
    }

    private function __construct() {}

    public function getName(): string
    {
        return self::NAME;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function getServiceId(): string
    {
        return self::SERVICE_ID;
    }

    public function getServiceExceptionClass(): string
    {
        return LambdaException::class;
    }

    public function getRuntimeIdentity(): string
    {
        return self::class;
    }

    public function getEffectiveAuthSchemes(): array
    {
        return self::AUTH_SCHEMES;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.lambda#SendDurableExecutionCallbackSuccess',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/2025-12-01/durable-execution-callbacks/{CallbackId}/succeed',
                    'pathSegments' => [['/2025-12-01/durable-execution-callbacks/', null, false], [null, 0, false], ['/succeed', null, false]]
                ],
                Schema::T_ERRORS => self::ERRORS
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return SendDurableExecutionCallbackSuccessRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return SendDurableExecutionCallbackSuccessResponse::schema();
    }

    public function getOutputSchema(): Schema
    {
        return self::outputSchema();
    }

    /**
     * @return list<Schema> Modeled error schemas.
     */
    public function getErrorSchemas(): array
    {
        return [
            CallbackTimeoutException::schema(),
            InvalidParameterValueException::schema(),
            KMSAccessDeniedException::schema(),
            KMSDisabledException::schema(),
            KMSInvalidStateException::schema(),
            KMSNotFoundException::schema(),
            ResourceNotFoundException::schema(),
            ServiceException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return SendDurableExecutionCallbackSuccessRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return SendDurableExecutionCallbackSuccessResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.lambda#CallbackTimeoutException' => CallbackTimeoutException::schema(),
            'CallbackTimeoutException' => CallbackTimeoutException::schema(),
            'com.amazonaws.lambda#InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'com.amazonaws.lambda#KMSAccessDeniedException' => KMSAccessDeniedException::schema(),
            'KMSAccessDeniedException' => KMSAccessDeniedException::schema(),
            'com.amazonaws.lambda#KMSDisabledException' => KMSDisabledException::schema(),
            'KMSDisabledException' => KMSDisabledException::schema(),
            'com.amazonaws.lambda#KMSInvalidStateException' => KMSInvalidStateException::schema(),
            'KMSInvalidStateException' => KMSInvalidStateException::schema(),
            'com.amazonaws.lambda#KMSNotFoundException' => KMSNotFoundException::schema(),
            'KMSNotFoundException' => KMSNotFoundException::schema(),
            'com.amazonaws.lambda#ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'com.amazonaws.lambda#ServiceException' => ServiceException::schema(),
            'ServiceException' => ServiceException::schema(),
            'com.amazonaws.lambda#TooManyRequestsException' => TooManyRequestsException::schema(),
            'TooManyRequestsException' => TooManyRequestsException::schema(),
            default => null
        };
    }

    public function getInputStreamMember(): ?Schema
    {
        return null;
    }

    public function getOutputStreamMember(): ?Schema
    {
        return null;
    }
}
