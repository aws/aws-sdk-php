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
use Aws\Services\Iam\Input\GetServiceLastAccessedDetailsRequest;
use Aws\Services\Iam\Output\GetServiceLastAccessedDetailsResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Retrieves a service last accessed report that was created using the GenerateServiceLastAccessedDetails operation. You
 * can use the JobId parameter in GetServiceLastAccessedDetails to retrieve the status of your report job. When the
 * report is complete, you can retrieve the generated report. The report includes a list of Amazon Web Services services
 * that the resource (user, group, role, or managed policy) can access. Service last accessed data does not use other
 * policy types when determining whether a resource could access a service. These other policy types include
 * resource-based policies, access control lists, Organizations policies, IAM permissions boundaries, and STS assume
 * role policies. It only applies permissions policy logic. For more about the evaluation of policy types, see
 * Evaluating policies in the IAM User Guide. For each service that the resource could access using permissions
 * policies, the operation returns details about the most recent access attempt. If there was no attempt, the service is
 * listed without details about the most recent attempt to access the service. If the operation fails, the
 * GetServiceLastAccessedDetails operation returns the reason that it failed. The GetServiceLastAccessedDetails
 * operation returns a list of services. This list includes the number of entities that have attempted to access the
 * service and the date and time of the last attempt. It also returns the ARN of the following entity, depending on the
 * resource ARN that you used to generate the report: User – Returns the user ARN that you used to generate the report
 * Group – Returns the ARN of the group member (user) that last attempted to access the service Role – Returns the
 * role ARN that you used to generate the report Policy – Returns the ARN of the user or role that last used the
 * policy to attempt to access the service By default, the list is sorted by service namespace. If you specified
 * ACTION_LEVEL granularity when you generated the report, this operation returns service and action last accessed data.
 * This includes the most recent access attempt for each tracked action within a service. Otherwise, this operation
 * returns only service data. For more information about service and action last accessed data, see Reducing permissions
 * using service last accessed data in the IAM User Guide.
 */
final class GetServiceLastAccessedDetailsOperation implements OperationInterface
{
    public const NAME = 'GetServiceLastAccessedDetails';
    public const ID = 'com.amazonaws.iam#GetServiceLastAccessedDetails';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = GetServiceLastAccessedDetailsRequest::class;
    public const OUTPUT_CLASS = GetServiceLastAccessedDetailsResponse::class;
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
    public const TARGET = 'GetServiceLastAccessedDetails';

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
            id: 'com.amazonaws.iam#GetServiceLastAccessedDetails',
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
        return GetServiceLastAccessedDetailsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetServiceLastAccessedDetailsResponse::schema();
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
        return GetServiceLastAccessedDetailsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetServiceLastAccessedDetailsResponse::fromMembers($members);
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
