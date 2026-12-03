<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Input\ResetServiceSpecificCredentialRequest;
use Aws\Services\Iam\Output\ResetServiceSpecificCredentialResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Resets the password for a service-specific credential. The new password is Amazon Web Services generated and
 * cryptographically strong. It cannot be configured by the user. Resetting the password immediately invalidates the
 * previous password associated with this user.
 */
final class ResetServiceSpecificCredentialOperation implements OperationInterface
{
    public const NAME = 'ResetServiceSpecificCredential';
    public const ID = 'com.amazonaws.iam#ResetServiceSpecificCredential';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = ResetServiceSpecificCredentialRequest::class;
    public const OUTPUT_CLASS = ResetServiceSpecificCredentialResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException'
    ];
    public const TARGET = 'ResetServiceSpecificCredential';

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
        return IamException::class;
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
            id: 'com.amazonaws.iam#ResetServiceSpecificCredential',
            type: ShapeType::Operation,
            traits: [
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
        return ResetServiceSpecificCredentialRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ResetServiceSpecificCredentialResponse::schema();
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
            NoSuchEntityException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ResetServiceSpecificCredentialRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ResetServiceSpecificCredentialResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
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
