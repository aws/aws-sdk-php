<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\CodeSigningConfigNotFoundException;
use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Input\GetFunctionCodeSigningConfigRequest;
use Aws\Services\Lambda\Output\GetFunctionCodeSigningConfigResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns the code signing configuration for the specified function.
 */
final class GetFunctionCodeSigningConfigOperation implements OperationInterface
{
    public const NAME = 'GetFunctionCodeSigningConfig';
    public const ID = 'com.amazonaws.lambda#GetFunctionCodeSigningConfig';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = GetFunctionCodeSigningConfigRequest::class;
    public const OUTPUT_CLASS = GetFunctionCodeSigningConfigResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.lambda#CodeSigningConfigNotFoundException' => 'com.amazonaws.lambda#CodeSigningConfigNotFoundException',
        'CodeSigningConfigNotFoundException' => 'com.amazonaws.lambda#CodeSigningConfigNotFoundException',
        'com.amazonaws.lambda#InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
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
            id: 'com.amazonaws.lambda#GetFunctionCodeSigningConfig',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'GET',
                    'uri' => '/2020-06-30/functions/{FunctionName}/code-signing-config',
                    'code' => 200,
                    'pathSegments' => [['/2020-06-30/functions/', null, false], [null, 0, false], ['/code-signing-config', null, false]]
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
        return GetFunctionCodeSigningConfigRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetFunctionCodeSigningConfigResponse::schema();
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
            CodeSigningConfigNotFoundException::schema(),
            InvalidParameterValueException::schema(),
            ResourceNotFoundException::schema(),
            ServiceException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetFunctionCodeSigningConfigRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetFunctionCodeSigningConfigResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.lambda#CodeSigningConfigNotFoundException' => CodeSigningConfigNotFoundException::schema(),
            'CodeSigningConfigNotFoundException' => CodeSigningConfigNotFoundException::schema(),
            'com.amazonaws.lambda#InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'InvalidParameterValueException' => InvalidParameterValueException::schema(),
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
