<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\ConcurrentModificationException;
use Aws\Services\Iam\Exception\DeleteConflictException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Exception\UnmodifiableEntityException;
use Aws\Services\Iam\Input\DeleteRoleRequest;
use Aws\Services\Iam\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Deletes the specified role. Unlike the Amazon Web Services Management Console, when you delete a role
 * programmatically, you must delete the items attached to the role manually, or the deletion fails. For more
 * information, see Deleting an IAM role. Before attempting to delete a role, remove the following attached items:
 * Inline policies (DeleteRolePolicy) Attached managed policies (DetachRolePolicy) Instance profile
 * (RemoveRoleFromInstanceProfile) Optional – Delete instance profile after detaching from role for resource clean up
 * (DeleteInstanceProfile) Make sure that you do not have any Amazon EC2 instances running with the role you are about
 * to delete. Deleting a role or instance profile that is associated with a running instance will break any applications
 * running on the instance.
 */
final class DeleteRoleOperation implements OperationInterface
{
    public const NAME = 'DeleteRole';
    public const ID = 'com.amazonaws.iam#DeleteRole';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = DeleteRoleRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModificationException' => 'com.amazonaws.iam#ConcurrentModificationException',
        'ConcurrentModification' => 'com.amazonaws.iam#ConcurrentModificationException',
        'com.amazonaws.iam#DeleteConflictException' => 'com.amazonaws.iam#DeleteConflictException',
        'DeleteConflictException' => 'com.amazonaws.iam#DeleteConflictException',
        'DeleteConflict' => 'com.amazonaws.iam#DeleteConflictException',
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
    public const TARGET = 'DeleteRole';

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
            id: 'com.amazonaws.iam#DeleteRole',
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
        return DeleteRoleRequest::schema();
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
            ConcurrentModificationException::schema(),
            DeleteConflictException::schema(),
            LimitExceededException::schema(),
            NoSuchEntityException::schema(),
            ServiceFailureException::schema(),
            UnmodifiableEntityException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return DeleteRoleRequest::fromMembers($members);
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
            'com.amazonaws.iam#ConcurrentModificationException' => ConcurrentModificationException::schema(),
            'ConcurrentModificationException' => ConcurrentModificationException::schema(),
            'ConcurrentModification' => ConcurrentModificationException::schema(),
            'com.amazonaws.iam#DeleteConflictException' => DeleteConflictException::schema(),
            'DeleteConflictException' => DeleteConflictException::schema(),
            'DeleteConflict' => DeleteConflictException::schema(),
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
