<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\KMSAccessDeniedException;
use Aws\Services\Lambda\Exception\KMSDisabledException;
use Aws\Services\Lambda\Exception\KMSInvalidStateException;
use Aws\Services\Lambda\Exception\KMSNotFoundException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Input\GetDurableExecutionHistoryRequest;
use Aws\Services\Lambda\Output\GetDurableExecutionHistoryResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Retrieves the execution history for a durable execution, showing all the steps, callbacks, and events that occurred
 * during the execution. This provides a detailed audit trail of the execution's progress over time. The history is
 * available while the execution is running and for a retention period after it completes (1-90 days, default 30 days).
 * You can control whether to include execution data such as step results and callback payloads.
 */
final class GetDurableExecutionHistoryOperation implements OperationInterface
{
    public const NAME = 'GetDurableExecutionHistory';
    public const ID = 'com.amazonaws.lambda#GetDurableExecutionHistory';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = GetDurableExecutionHistoryRequest::class;
    public const OUTPUT_CLASS = GetDurableExecutionHistoryResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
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
            id: 'com.amazonaws.lambda#GetDurableExecutionHistory',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'GET',
                    'uri' => '/2025-12-01/durable-executions/{DurableExecutionArn}/history',
                    'code' => 200,
                    'pathSegments' => [['/2025-12-01/durable-executions/', null, false], [null, 0, false], ['/history', null, false]]
                ],
                Schema::T_PAGINATED => [
                    'inputToken' => 'Marker',
                    'outputToken' => 'NextMarker',
                    'items' => 'Events',
                    'pageSize' => 'MaxItems'
                ],
                Schema::T_ERRORS => self::ERRORS,
                Schema::T_READ_ONLY => true
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetDurableExecutionHistoryRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetDurableExecutionHistoryResponse::schema();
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
        return GetDurableExecutionHistoryRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetDurableExecutionHistoryResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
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
