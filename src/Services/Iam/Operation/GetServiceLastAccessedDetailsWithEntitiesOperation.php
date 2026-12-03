<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Input\GetServiceLastAccessedDetailsWithEntitiesRequest;
use Aws\Services\Iam\Output\GetServiceLastAccessedDetailsWithEntitiesResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * After you generate a group or policy report using the GenerateServiceLastAccessedDetails operation, you can use the
 * JobId parameter in GetServiceLastAccessedDetailsWithEntities. This operation retrieves the status of your report job
 * and a list of entities that could have used group or policy permissions to access the specified service. Group –
 * For a group report, this operation returns a list of users in the group that could have used the group’s policies
 * in an attempt to access the service. Policy – For a policy report, this operation returns a list of entities (users
 * or roles) that could have used the policy in an attempt to access the service. You can also use this operation for
 * user or role reports to retrieve details about those entities. If the operation fails, the
 * GetServiceLastAccessedDetailsWithEntities operation returns the reason that it failed. By default, the list of
 * associated entities is sorted by date, with the most recent access listed first.
 */
final class GetServiceLastAccessedDetailsWithEntitiesOperation implements OperationInterface
{
    public const NAME = 'GetServiceLastAccessedDetailsWithEntities';
    public const ID = 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntities';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = GetServiceLastAccessedDetailsWithEntitiesRequest::class;
    public const OUTPUT_CLASS = GetServiceLastAccessedDetailsWithEntitiesResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInputException' => 'com.amazonaws.iam#InvalidInputException',
        'InvalidInput' => 'com.amazonaws.iam#InvalidInputException',
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException'
    ];
    public const TARGET = 'GetServiceLastAccessedDetailsWithEntities';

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
            id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntities',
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
        return GetServiceLastAccessedDetailsWithEntitiesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetServiceLastAccessedDetailsWithEntitiesResponse::schema();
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
            NoSuchEntityException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetServiceLastAccessedDetailsWithEntitiesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetServiceLastAccessedDetailsWithEntitiesResponse::fromMembers($members);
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
