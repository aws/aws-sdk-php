<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\EntityTemporarilyUnmodifiableException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidUserTypeException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\PasswordPolicyViolationException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\ChangePasswordRequest;
use Aws\Services\Iam\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Changes the password of the IAM user who is calling this operation. This operation can be performed using the CLI,
 * the Amazon Web Services API, or the My Security Credentials page in the Amazon Web Services Management Console. The
 * Amazon Web Services account root user password is not affected by this operation. Use UpdateLoginProfile to use the
 * CLI, the Amazon Web Services API, or the Users page in the IAM console to change the password for any IAM user. For
 * more information about modifying passwords, see Managing passwords in the IAM User Guide.
 */
final class ChangePasswordOperation implements OperationInterface
{
    public const NAME = 'ChangePassword';
    public const ID = 'com.amazonaws.iam#ChangePassword';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = ChangePasswordRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#EntityTemporarilyUnmodifiableException' => 'com.amazonaws.iam#EntityTemporarilyUnmodifiableException',
        'EntityTemporarilyUnmodifiableException' => 'com.amazonaws.iam#EntityTemporarilyUnmodifiableException',
        'EntityTemporarilyUnmodifiable' => 'com.amazonaws.iam#EntityTemporarilyUnmodifiableException',
        'com.amazonaws.iam#InvalidUserTypeException' => 'com.amazonaws.iam#InvalidUserTypeException',
        'InvalidUserTypeException' => 'com.amazonaws.iam#InvalidUserTypeException',
        'InvalidUserType' => 'com.amazonaws.iam#InvalidUserTypeException',
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#PasswordPolicyViolationException' => 'com.amazonaws.iam#PasswordPolicyViolationException',
        'PasswordPolicyViolationException' => 'com.amazonaws.iam#PasswordPolicyViolationException',
        'PasswordPolicyViolation' => 'com.amazonaws.iam#PasswordPolicyViolationException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'ChangePassword';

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
            id: 'com.amazonaws.iam#ChangePassword',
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
        return ChangePasswordRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return Unit::schema();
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
            EntityTemporarilyUnmodifiableException::schema(),
            InvalidUserTypeException::schema(),
            LimitExceededException::schema(),
            NoSuchEntityException::schema(),
            PasswordPolicyViolationException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ChangePasswordRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return Unit::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#EntityTemporarilyUnmodifiableException' => EntityTemporarilyUnmodifiableException::schema(),
            'EntityTemporarilyUnmodifiableException' => EntityTemporarilyUnmodifiableException::schema(),
            'EntityTemporarilyUnmodifiable' => EntityTemporarilyUnmodifiableException::schema(),
            'com.amazonaws.iam#InvalidUserTypeException' => InvalidUserTypeException::schema(),
            'InvalidUserTypeException' => InvalidUserTypeException::schema(),
            'InvalidUserType' => InvalidUserTypeException::schema(),
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
            'com.amazonaws.iam#PasswordPolicyViolationException' => PasswordPolicyViolationException::schema(),
            'PasswordPolicyViolationException' => PasswordPolicyViolationException::schema(),
            'PasswordPolicyViolation' => PasswordPolicyViolationException::schema(),
            'com.amazonaws.iam#ServiceFailureException' => ServiceFailureException::schema(),
            'ServiceFailureException' => ServiceFailureException::schema(),
            'ServiceFailure' => ServiceFailureException::schema(),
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
