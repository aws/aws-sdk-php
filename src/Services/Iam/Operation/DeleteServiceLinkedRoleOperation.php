<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\DeleteServiceLinkedRoleRequest;
use Aws\Services\Iam\Output\DeleteServiceLinkedRoleResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Submits a service-linked role deletion request and returns a DeletionTaskId, which you can use to check the status of
 * the deletion. Before you call this operation, confirm that the role has no active sessions and that any resources
 * used by the role in the linked service are deleted. If you call this operation more than once for the same
 * service-linked role and an earlier deletion task is not complete, then the DeletionTaskId of the earlier request is
 * returned. If you submit a deletion request for a service-linked role whose linked service is still accessing a
 * resource, then the deletion task fails. If it fails, the GetServiceLinkedRoleDeletionStatus operation returns the
 * reason for the failure, usually including the resources that must be deleted. To delete the service-linked role, you
 * must first remove those resources from the linked service and then submit the deletion request again. Resources are
 * specific to the service that is linked to the role. For more information about removing resources from a service, see
 * the Amazon Web Services documentation for your service. For more information about service-linked roles, see Roles
 * terms and concepts: Amazon Web Services service-linked role in the IAM User Guide.
 */
final class DeleteServiceLinkedRoleOperation implements OperationInterface
{
    public const NAME = 'DeleteServiceLinkedRole';
    public const ID = 'com.amazonaws.iam#DeleteServiceLinkedRole';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = DeleteServiceLinkedRoleRequest::class;
    public const OUTPUT_CLASS = DeleteServiceLinkedRoleResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.iam#LimitExceededException',
        'LimitExceeded' => 'com.amazonaws.iam#LimitExceededException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'DeleteServiceLinkedRole';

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
            id: 'com.amazonaws.iam#DeleteServiceLinkedRole',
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
        return DeleteServiceLinkedRoleRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DeleteServiceLinkedRoleResponse::schema();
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
            LimitExceededException::schema(),
            NoSuchEntityException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return DeleteServiceLinkedRoleRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DeleteServiceLinkedRoleResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'LimitExceeded' => LimitExceededException::schema(),
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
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
