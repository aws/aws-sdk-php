<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\ListUsersRequest;
use Aws\Services\Iam\Output\ListUsersResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Lists the IAM users that have the specified path prefix. If no path prefix is specified, the operation returns all
 * users in the Amazon Web Services account. If there are none, the operation returns an empty list. IAM
 * resource-listing operations return a subset of the available attributes for the resource. This operation does not
 * return the following attributes, even though they are an attribute of the returned object: PermissionsBoundary Tags
 * To view all of the information for a user, see GetUser. You can paginate the results using the MaxItems and Marker
 * parameters.
 */
final class ListUsersOperation implements OperationInterface
{
    public const NAME = 'ListUsers';
    public const ID = 'com.amazonaws.iam#ListUsers';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = ListUsersRequest::class;
    public const OUTPUT_CLASS = ListUsersResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'ListUsers';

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
            id: 'com.amazonaws.iam#ListUsers',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'Marker',
                    'outputToken' => 'Marker',
                    'items' => 'Users',
                    'pageSize' => 'MaxItems'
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
        return ListUsersRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ListUsersResponse::schema();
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
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ListUsersRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ListUsersResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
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
