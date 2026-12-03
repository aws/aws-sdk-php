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
use Aws\Services\Iam\Input\GenerateServiceLastAccessedDetailsRequest;
use Aws\Services\Iam\Output\GenerateServiceLastAccessedDetailsResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Generates a report that includes details about when an IAM resource (user, group, role, or policy) was last used in
 * an attempt to access Amazon Web Services services. Recent activity usually appears within four hours. IAM reports
 * activity for at least the last 400 days, or less if your Region began supporting this feature within the last year.
 * For more information, see Regions where data is tracked. For more information about services and actions for which
 * action last accessed information is displayed, see IAM action last accessed information services and actions. The
 * service last accessed data includes all attempts to access an Amazon Web Services API, not just the successful ones.
 * This includes all attempts that were made using the Amazon Web Services Management Console, the Amazon Web Services
 * API through any of the SDKs, or any of the command line tools. An unexpected entry in the service last accessed data
 * does not mean that your account has been compromised, because the request might have been denied. Refer to your
 * CloudTrail logs as the authoritative source for information about all API calls and whether they were successful or
 * denied access. For more information, see Logging IAM events with CloudTrail in the IAM User Guide. The
 * GenerateServiceLastAccessedDetails operation returns a JobId. Use this parameter in the following operations to
 * retrieve the following details from your report: GetServiceLastAccessedDetails – Use this operation for users,
 * groups, roles, or policies to list every Amazon Web Services service that the resource could access using permissions
 * policies. For each service, the response includes information about the most recent access attempt. The JobId
 * returned by GenerateServiceLastAccessedDetail must be used by the same role within a session, or by the same user
 * when used to call GetServiceLastAccessedDetail. GetServiceLastAccessedDetailsWithEntities – Use this operation for
 * groups and policies to list information about the associated entities (users or roles) that attempted to access a
 * specific Amazon Web Services service. To check the status of the GenerateServiceLastAccessedDetails request, use the
 * JobId parameter in the same operations and test the JobStatus response parameter. For additional information about
 * the permissions policies that allow an identity (user, group, or role) to access specific services, use the
 * ListPoliciesGrantingServiceAccess operation. Service last accessed data does not use other policy types when
 * determining whether a resource could access a service. These other policy types include resource-based policies,
 * access control lists, Organizations policies, IAM permissions boundaries, and STS assume role policies. It only
 * applies permissions policy logic. For more about the evaluation of policy types, see Evaluating policies in the IAM
 * User Guide. For more information about service and action last accessed data, see Reducing permissions using service
 * last accessed data in the IAM User Guide.
 */
final class GenerateServiceLastAccessedDetailsOperation implements OperationInterface
{
    public const NAME = 'GenerateServiceLastAccessedDetails';
    public const ID = 'com.amazonaws.iam#GenerateServiceLastAccessedDetails';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = GenerateServiceLastAccessedDetailsRequest::class;
    public const OUTPUT_CLASS = GenerateServiceLastAccessedDetailsResponse::class;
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
    public const TARGET = 'GenerateServiceLastAccessedDetails';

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
            id: 'com.amazonaws.iam#GenerateServiceLastAccessedDetails',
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
        return GenerateServiceLastAccessedDetailsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GenerateServiceLastAccessedDetailsResponse::schema();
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
        return GenerateServiceLastAccessedDetailsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GenerateServiceLastAccessedDetailsResponse::fromMembers($members);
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
