<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\PolicyNotAttachableException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Exception\UnmodifiableEntityException;
use Aws\Services\Iam\Input\AttachRolePolicyRequest;
use Aws\Services\Iam\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Attaches the specified managed policy to the specified IAM role. When you attach a managed policy to a role, the
 * managed policy becomes part of the role's permission (access) policy. You cannot use a managed policy as the role's
 * trust policy. The role's trust policy is created at the same time as the role, using CreateRole . You can update a
 * role's trust policy using UpdateAssumerolePolicy . Use this operation to attach a managed policy to a role. To embed
 * an inline policy in a role, use PutRolePolicy . For more information about policies, see Managed policies and inline
 * policies in the IAM User Guide. As a best practice, you can validate your IAM policies. To learn more, see Validating
 * IAM policies in the IAM User Guide.
 */
final class AttachRolePolicyOperation implements OperationInterface
{
    public const NAME = 'AttachRolePolicy';
    public const ID = 'com.amazonaws.iam#AttachRolePolicy';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = AttachRolePolicyRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInput' => 'com.amazonaws.iam#InvalidInputException',
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#PolicyNotAttachableException' => 'com.amazonaws.iam#PolicyNotAttachableException',
        'PolicyNotAttachableException' => 'com.amazonaws.iam#PolicyNotAttachableException',
        'PolicyNotAttachable' => 'com.amazonaws.iam#PolicyNotAttachableException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException',
        'com.amazonaws.iam#UnmodifiableEntityException' => 'com.amazonaws.iam#UnmodifiableEntityException',
        'UnmodifiableEntityException' => 'com.amazonaws.iam#UnmodifiableEntityException',
        'UnmodifiableEntity' => 'com.amazonaws.iam#UnmodifiableEntityException'
    ];
    public const TARGET = 'AttachRolePolicy';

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
            id: 'com.amazonaws.iam#AttachRolePolicy',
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
        return AttachRolePolicyRequest::schema();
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
            InvalidInputException::schema(),
            LimitExceededException::schema(),
            NoSuchEntityException::schema(),
            PolicyNotAttachableException::schema(),
            ServiceFailureException::schema(),
            UnmodifiableEntityException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return AttachRolePolicyRequest::fromMembers($members);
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
            'com.amazonaws.iam#InvalidInputException' => InvalidInputException::schema(),
            'InvalidInputException' => InvalidInputException::schema(),
            'InvalidInput' => InvalidInputException::schema(),
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
            'com.amazonaws.iam#PolicyNotAttachableException' => PolicyNotAttachableException::schema(),
            'PolicyNotAttachableException' => PolicyNotAttachableException::schema(),
            'PolicyNotAttachable' => PolicyNotAttachableException::schema(),
            'com.amazonaws.iam#ServiceFailureException' => ServiceFailureException::schema(),
            'ServiceFailureException' => ServiceFailureException::schema(),
            'ServiceFailure' => ServiceFailureException::schema(),
            'com.amazonaws.iam#UnmodifiableEntityException' => UnmodifiableEntityException::schema(),
            'UnmodifiableEntityException' => UnmodifiableEntityException::schema(),
            'UnmodifiableEntity' => UnmodifiableEntityException::schema(),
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
