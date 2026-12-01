<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\CodeStorageExceededException;
use Aws\Services\Lambda\Exception\FunctionVersionsPerCapacityProviderLimitExceededException;
use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\PreconditionFailedException;
use Aws\Services\Lambda\Exception\ResourceConflictException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Input\PublishVersionRequest;
use Aws\Services\Lambda\Output\FunctionConfiguration;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a version from the current code and configuration of a Lambda Event Function. Use versions to create a
 * snapshot of your function code and configuration that doesn't change. Lambda doesn't publish a version if the
 * function's configuration and code haven't changed since the last version. Use UpdateFunctionCode or
 * UpdateFunctionConfiguration to update the function before publishing a version. Clients can invoke versions directly
 * or with an alias. To create an alias, use CreateAlias.
 */
final class PublishVersionOperation implements OperationInterface
{
    public const NAME = 'PublishVersion';
    public const ID = 'com.amazonaws.lambda#PublishVersion';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = PublishVersionRequest::class;
    public const OUTPUT_CLASS = FunctionConfiguration::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.lambda#CodeStorageExceededException' => 'com.amazonaws.lambda#CodeStorageExceededException',
        'CodeStorageExceededException' => 'com.amazonaws.lambda#CodeStorageExceededException',
        'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException' => 'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException',
        'FunctionVersionsPerCapacityProviderLimitExceededException' => 'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException',
        'com.amazonaws.lambda#InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'com.amazonaws.lambda#PreconditionFailedException' => 'com.amazonaws.lambda#PreconditionFailedException',
        'PreconditionFailedException' => 'com.amazonaws.lambda#PreconditionFailedException',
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
            id: 'com.amazonaws.lambda#PublishVersion',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/2015-03-31/functions/{FunctionName}/versions',
                    'code' => 201,
                    'pathSegments' => [['/2015-03-31/functions/', null, false], [null, 0, false], ['/versions', null, false]]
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
        return PublishVersionRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return FunctionConfiguration::schema();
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
            CodeStorageExceededException::schema(),
            FunctionVersionsPerCapacityProviderLimitExceededException::schema(),
            InvalidParameterValueException::schema(),
            PreconditionFailedException::schema(),
            ResourceConflictException::schema(),
            ResourceNotFoundException::schema(),
            ServiceException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return PublishVersionRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return FunctionConfiguration::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.lambda#CodeStorageExceededException' => CodeStorageExceededException::schema(),
            'CodeStorageExceededException' => CodeStorageExceededException::schema(),
            'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException' => FunctionVersionsPerCapacityProviderLimitExceededException::schema(),
            'FunctionVersionsPerCapacityProviderLimitExceededException' => FunctionVersionsPerCapacityProviderLimitExceededException::schema(),
            'com.amazonaws.lambda#InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'com.amazonaws.lambda#PreconditionFailedException' => PreconditionFailedException::schema(),
            'PreconditionFailedException' => PreconditionFailedException::schema(),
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
