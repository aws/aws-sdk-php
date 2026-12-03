<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\EntityAlreadyExistsException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Exception\UnmodifiableEntityException;
use Aws\Services\Iam\Input\AddRoleToInstanceProfileRequest;
use Aws\Services\Iam\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Adds the specified IAM role to the specified instance profile. An instance profile can contain only one role, and
 * this quota cannot be increased. You can remove the existing role and then add a different role to an instance
 * profile. You must then wait for the change to appear across all of Amazon Web Services because of eventual
 * consistency. To force the change, you must disassociate the instance profile and then associate the instance profile,
 * or you can stop your instance and then restart it. The caller of this operation must be granted the PassRole
 * permission on the IAM role by a permissions policy. When using the iam:AssociatedResourceArn condition in a policy to
 * restrict the PassRole IAM action, special considerations apply if the policy is intended to define access for the
 * AddRoleToInstanceProfile action. In this case, you cannot specify a Region or instance ID in the EC2 instance ARN.
 * The ARN value must be arn:aws:ec2:*:CallerAccountId:instance/*. Using any other ARN value may lead to unexpected
 * evaluation results. For more information about roles, see IAM roles in the IAM User Guide. For more information about
 * instance profiles, see Using instance profiles in the IAM User Guide.
 */
final class AddRoleToInstanceProfileOperation implements OperationInterface
{
    public const NAME = 'AddRoleToInstanceProfile';
    public const ID = 'com.amazonaws.iam#AddRoleToInstanceProfile';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = AddRoleToInstanceProfileRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#EntityAlreadyExistsException' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'EntityAlreadyExistsException' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'EntityAlreadyExists' => 'com.amazonaws.iam#EntityAlreadyExistsException',
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException',
        'com.amazonaws.iam#UnmodifiableEntityException' => 'com.amazonaws.iam#UnmodifiableEntityException',
        'UnmodifiableEntityException' => 'com.amazonaws.iam#UnmodifiableEntityException',
        'UnmodifiableEntity' => 'com.amazonaws.iam#UnmodifiableEntityException'
    ];
    public const TARGET = 'AddRoleToInstanceProfile';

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
            id: 'com.amazonaws.iam#AddRoleToInstanceProfile',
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
        return AddRoleToInstanceProfileRequest::schema();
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
            EntityAlreadyExistsException::schema(),
            LimitExceededException::schema(),
            NoSuchEntityException::schema(),
            ServiceFailureException::schema(),
            UnmodifiableEntityException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return AddRoleToInstanceProfileRequest::fromMembers($members);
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
            'com.amazonaws.iam#EntityAlreadyExistsException' => EntityAlreadyExistsException::schema(),
            'EntityAlreadyExistsException' => EntityAlreadyExistsException::schema(),
            'EntityAlreadyExists' => EntityAlreadyExistsException::schema(),
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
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
