<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\CodeSigningConfigNotFoundException;
use Aws\Services\Lambda\Exception\CodeStorageExceededException;
use Aws\Services\Lambda\Exception\CodeVerificationFailedException;
use Aws\Services\Lambda\Exception\FunctionVersionsPerCapacityProviderLimitExceededException;
use Aws\Services\Lambda\Exception\InvalidCodeSignatureException;
use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\ResourceConflictException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Input\CreateFunctionRequest;
use Aws\Services\Lambda\Output\FunctionConfiguration;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a Lambda Event Function. To create a function, you need a deployment package and an execution role. The
 * deployment package is a .zip file archive or container image that contains your function code. The execution role
 * grants the function permission to use Amazon Web Services services, such as Amazon CloudWatch Logs for log streaming
 * and X-Ray for request tracing. If the deployment package is a container image, then you set the package type to
 * Image. For a container image, the code property must include the URI of a container image in the Amazon ECR registry.
 * You do not need to specify the handler and runtime properties. If the deployment package is a .zip file archive, then
 * you set the package type to Zip. For a .zip file archive, the code property specifies the location of the .zip file.
 * You must also specify the handler and runtime properties. The code in the deployment package must be compatible with
 * the target instruction set architecture of the function (x86-64 or arm64). If you do not specify the architecture,
 * then the default value is x86-64. When you create a function, Lambda provisions an instance of the function and its
 * supporting resources. If your function connects to a VPC, this process can take a minute or so. During this time, you
 * can't invoke or modify the function. The State, StateReason, and StateReasonCode fields in the response from
 * GetFunctionConfiguration indicate when the function is ready to invoke. For more information, see Lambda function
 * states. A function has an unpublished version, and can have published versions and aliases. The unpublished version
 * changes when you update your function's code and configuration. A published version is a snapshot of your function
 * code and configuration that can't be changed. An alias is a named resource that maps to a version, and can be changed
 * to map to a different version. Use the Publish parameter to create version 1 of your function from its initial
 * configuration. The other parameters let you configure version-specific and function-level settings. You can modify
 * version-specific settings later with UpdateFunctionConfiguration. Function-level settings apply to both the
 * unpublished and published versions of the function, and include tags (TagResource) and per-function concurrency
 * limits (PutFunctionConcurrency). You can use code signing if your deployment package is a .zip file archive. To
 * enable code signing for this function, specify the ARN of a code-signing configuration. When a user attempts to
 * deploy a code package with UpdateFunctionCode, Lambda checks that the code package has a valid signature from a
 * trusted publisher. The code-signing configuration includes set of signing profiles, which define the trusted
 * publishers for this function. If another Amazon Web Services account or an Amazon Web Services service invokes your
 * function, use AddPermission to grant permission by creating a resource-based Identity and Access Management (IAM)
 * policy. You can grant permissions at the function level, on a version, or on an alias. To invoke your function
 * directly, use Invoke. To invoke your function in response to events in other Amazon Web Services services, create an
 * event source mapping (CreateEventSourceMapping), or configure a function trigger in the other service. For more
 * information, see Invoking Lambda functions.
 */
final class CreateFunctionOperation implements OperationInterface
{
    public const NAME = 'CreateFunction';
    public const ID = 'com.amazonaws.lambda#CreateFunction';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = CreateFunctionRequest::class;
    public const OUTPUT_CLASS = FunctionConfiguration::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.lambda#CodeSigningConfigNotFoundException' => 'com.amazonaws.lambda#CodeSigningConfigNotFoundException',
        'CodeSigningConfigNotFoundException' => 'com.amazonaws.lambda#CodeSigningConfigNotFoundException',
        'com.amazonaws.lambda#CodeStorageExceededException' => 'com.amazonaws.lambda#CodeStorageExceededException',
        'CodeStorageExceededException' => 'com.amazonaws.lambda#CodeStorageExceededException',
        'com.amazonaws.lambda#CodeVerificationFailedException' => 'com.amazonaws.lambda#CodeVerificationFailedException',
        'CodeVerificationFailedException' => 'com.amazonaws.lambda#CodeVerificationFailedException',
        'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException' => 'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException',
        'FunctionVersionsPerCapacityProviderLimitExceededException' => 'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException',
        'com.amazonaws.lambda#InvalidCodeSignatureException' => 'com.amazonaws.lambda#InvalidCodeSignatureException',
        'InvalidCodeSignatureException' => 'com.amazonaws.lambda#InvalidCodeSignatureException',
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
            id: 'com.amazonaws.lambda#CreateFunction',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/2015-03-31/functions',
                    'code' => 201
                ],
                Schema::T_ERRORS => self::ERRORS,
                Schema::T_IDEMPOTENT => true
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateFunctionRequest::schema();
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
            CodeStorageExceededException::schema(),
            CodeVerificationFailedException::schema(),
            FunctionVersionsPerCapacityProviderLimitExceededException::schema(),
            InvalidCodeSignatureException::schema(),
            InvalidParameterValueException::schema(),
            ResourceConflictException::schema(),
            ResourceNotFoundException::schema(),
            ServiceException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CreateFunctionRequest::fromMembers($members);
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
            'com.amazonaws.lambda#CodeStorageExceededException' => CodeStorageExceededException::schema(),
            'CodeStorageExceededException' => CodeStorageExceededException::schema(),
            'com.amazonaws.lambda#CodeVerificationFailedException' => CodeVerificationFailedException::schema(),
            'CodeVerificationFailedException' => CodeVerificationFailedException::schema(),
            'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException' => FunctionVersionsPerCapacityProviderLimitExceededException::schema(),
            'FunctionVersionsPerCapacityProviderLimitExceededException' => FunctionVersionsPerCapacityProviderLimitExceededException::schema(),
            'com.amazonaws.lambda#InvalidCodeSignatureException' => InvalidCodeSignatureException::schema(),
            'InvalidCodeSignatureException' => InvalidCodeSignatureException::schema(),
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
