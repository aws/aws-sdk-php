<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\ResourceConflictException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Input\PutFunctionEventInvokeConfigRequest;
use Aws\Services\Lambda\Output\FunctionEventInvokeConfig;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Configures options for asynchronous invocation on a function, version, or alias. If a configuration already exists
 * for a function, version, or alias, this operation overwrites it. If you exclude any settings, they are removed. To
 * set one option without affecting existing settings for other options, use UpdateFunctionEventInvokeConfig. By
 * default, Lambda retries an asynchronous invocation twice if the function returns an error. It retains events in a
 * queue for up to six hours. When an event fails all processing attempts or stays in the asynchronous invocation queue
 * for too long, Lambda discards it. To retain discarded events, configure a dead-letter queue with
 * UpdateFunctionConfiguration. To send an invocation record to a queue, topic, S3 bucket, function, or event bus,
 * specify a destination. You can configure separate destinations for successful invocations (on-success) and events
 * that fail all processing attempts (on-failure). You can configure destinations in addition to or instead of a
 * dead-letter queue. S3 buckets are supported only for on-failure destinations. To retain records of successful
 * invocations, use another destination type.
 */
final class PutFunctionEventInvokeConfigOperation implements OperationInterface
{
    public const NAME = 'PutFunctionEventInvokeConfig';
    public const ID = 'com.amazonaws.lambda#PutFunctionEventInvokeConfig';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = PutFunctionEventInvokeConfigRequest::class;
    public const OUTPUT_CLASS = FunctionEventInvokeConfig::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.lambda#InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'com.amazonaws.lambda#ResourceConflictException' => 'com.amazonaws.lambda#ResourceConflictException',
        'ResourceConflictException' => 'com.amazonaws.lambda#ResourceConflictException',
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
            id: 'com.amazonaws.lambda#PutFunctionEventInvokeConfig',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'PUT',
                    'uri' => '/2019-09-25/functions/{FunctionName}/event-invoke-config',
                    'code' => 200,
                    'pathSegments' => [['/2019-09-25/functions/', null, false], [null, 0, false], ['/event-invoke-config', null, false]]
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
        return PutFunctionEventInvokeConfigRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return FunctionEventInvokeConfig::schema();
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
            ResourceConflictException::schema(),
            ResourceNotFoundException::schema(),
            ServiceException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return PutFunctionEventInvokeConfigRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return FunctionEventInvokeConfig::fromMembers($members);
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
            'com.amazonaws.lambda#ResourceConflictException' => ResourceConflictException::schema(),
            'ResourceConflictException' => ResourceConflictException::schema(),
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
