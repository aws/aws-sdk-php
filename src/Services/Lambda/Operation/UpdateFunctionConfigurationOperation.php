<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\CodeSigningConfigNotFoundException;
use Aws\Services\Lambda\Exception\CodeVerificationFailedException;
use Aws\Services\Lambda\Exception\InvalidCodeSignatureException;
use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\PreconditionFailedException;
use Aws\Services\Lambda\Exception\ResourceConflictException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Input\UpdateFunctionConfigurationRequest;
use Aws\Services\Lambda\Output\FunctionConfiguration;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies the version-specific settings of a Lambda Event Function. When you update a function, Lambda provisions an
 * instance of the function and its supporting resources. If your function connects to a VPC, this process can take a
 * minute. During this time, you can't modify the function, but you can still invoke it. The LastUpdateStatus,
 * LastUpdateStatusReason, and LastUpdateStatusReasonCode fields in the response from GetFunctionConfiguration indicate
 * when the update is complete and the function is processing events with the new configuration. For more information,
 * see Lambda function states. These settings can vary between versions of a function and are locked when you publish a
 * version. You can't modify the configuration of a published version, only the unpublished version. To configure
 * function concurrency, use PutFunctionConcurrency. To grant invoke permissions to an Amazon Web Services account or
 * Amazon Web Services service, use AddPermission.
 */
final class UpdateFunctionConfigurationOperation implements OperationInterface
{
    public const NAME = 'UpdateFunctionConfiguration';
    public const ID = 'com.amazonaws.lambda#UpdateFunctionConfiguration';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = UpdateFunctionConfigurationRequest::class;
    public const OUTPUT_CLASS = FunctionConfiguration::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.lambda#CodeSigningConfigNotFoundException' => 'com.amazonaws.lambda#CodeSigningConfigNotFoundException',
        'CodeSigningConfigNotFoundException' => 'com.amazonaws.lambda#CodeSigningConfigNotFoundException',
        'com.amazonaws.lambda#CodeVerificationFailedException' => 'com.amazonaws.lambda#CodeVerificationFailedException',
        'CodeVerificationFailedException' => 'com.amazonaws.lambda#CodeVerificationFailedException',
        'com.amazonaws.lambda#InvalidCodeSignatureException' => 'com.amazonaws.lambda#InvalidCodeSignatureException',
        'InvalidCodeSignatureException' => 'com.amazonaws.lambda#InvalidCodeSignatureException',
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
            id: 'com.amazonaws.lambda#UpdateFunctionConfiguration',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'PUT',
                    'uri' => '/2015-03-31/functions/{FunctionName}/configuration',
                    'code' => 200,
                    'pathSegments' => [['/2015-03-31/functions/', null, false], [null, 0, false], ['/configuration', null, false]]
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
        return UpdateFunctionConfigurationRequest::schema();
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
            CodeSigningConfigNotFoundException::schema(),
            CodeVerificationFailedException::schema(),
            InvalidCodeSignatureException::schema(),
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
        return UpdateFunctionConfigurationRequest::fromMembers($members);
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
            'com.amazonaws.lambda#CodeSigningConfigNotFoundException' => CodeSigningConfigNotFoundException::schema(),
            'CodeSigningConfigNotFoundException' => CodeSigningConfigNotFoundException::schema(),
            'com.amazonaws.lambda#CodeVerificationFailedException' => CodeVerificationFailedException::schema(),
            'CodeVerificationFailedException' => CodeVerificationFailedException::schema(),
            'com.amazonaws.lambda#InvalidCodeSignatureException' => InvalidCodeSignatureException::schema(),
            'InvalidCodeSignatureException' => InvalidCodeSignatureException::schema(),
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
