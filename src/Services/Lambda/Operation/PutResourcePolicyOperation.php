<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Operation;

use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\PolicyLengthExceededException;
use Aws\Services\Lambda\Exception\PreconditionFailedException;
use Aws\Services\Lambda\Exception\PublicPolicyException;
use Aws\Services\Lambda\Exception\ResourceConflictException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Input\PutResourcePolicyRequest;
use Aws\Services\Lambda\Output\PutResourcePolicyResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Adds a resource-based policy to a Lambda resource. Resource-based policies grant access to other Amazon Web Services
 * accounts, organizations, or services. Resource-based policies apply to a single Lambda resource (for example, a
 * function, function version, or function alias). This operation replaces any existing policy on the Lambda resource.
 * If you previously added permissions using the AddPermission operation, the new policy overwrites those permissions.
 */
final class PutResourcePolicyOperation implements OperationInterface
{
    public const NAME = 'PutResourcePolicy';
    public const ID = 'com.amazonaws.lambda#PutResourcePolicy';
    public const SERVICE_ID = 'com.amazonaws.lambda#AWSGirApiService';
    public const INPUT_CLASS = PutResourcePolicyRequest::class;
    public const OUTPUT_CLASS = PutResourcePolicyResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.lambda#InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'InvalidParameterValueException' => 'com.amazonaws.lambda#InvalidParameterValueException',
        'com.amazonaws.lambda#PolicyLengthExceededException' => 'com.amazonaws.lambda#PolicyLengthExceededException',
        'PolicyLengthExceededException' => 'com.amazonaws.lambda#PolicyLengthExceededException',
        'com.amazonaws.lambda#PreconditionFailedException' => 'com.amazonaws.lambda#PreconditionFailedException',
        'PreconditionFailedException' => 'com.amazonaws.lambda#PreconditionFailedException',
        'com.amazonaws.lambda#PublicPolicyException' => 'com.amazonaws.lambda#PublicPolicyException',
        'PublicPolicyException' => 'com.amazonaws.lambda#PublicPolicyException',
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
            id: 'com.amazonaws.lambda#PutResourcePolicy',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'PUT',
                    'uri' => '/2026-07-09/resource-policy/{ResourceArn}',
                    'code' => 200,
                    'pathSegments' => [['/2026-07-09/resource-policy/', null, false], [null, 0, false]]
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
        return PutResourcePolicyRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return PutResourcePolicyResponse::schema();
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
            PolicyLengthExceededException::schema(),
            PreconditionFailedException::schema(),
            PublicPolicyException::schema(),
            ResourceConflictException::schema(),
            ResourceNotFoundException::schema(),
            ServiceException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return PutResourcePolicyRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return PutResourcePolicyResponse::fromMembers($members);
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
            'com.amazonaws.lambda#PolicyLengthExceededException' => PolicyLengthExceededException::schema(),
            'PolicyLengthExceededException' => PolicyLengthExceededException::schema(),
            'com.amazonaws.lambda#PreconditionFailedException' => PreconditionFailedException::schema(),
            'PreconditionFailedException' => PreconditionFailedException::schema(),
            'com.amazonaws.lambda#PublicPolicyException' => PublicPolicyException::schema(),
            'PublicPolicyException' => PublicPolicyException::schema(),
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
