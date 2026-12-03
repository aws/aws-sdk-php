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
use Aws\Services\Iam\Input\ListPoliciesGrantingServiceAccessRequest;
use Aws\Services\Iam\Output\ListPoliciesGrantingServiceAccessResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Retrieves a list of policies that the IAM identity (user, group, or role) can use to access each specified service.
 * This operation does not use other policy types when determining whether a resource could access a service. These
 * other policy types include resource-based policies, access control lists, Organizations policies, IAM permissions
 * boundaries, and STS assume role policies. It only applies permissions policy logic. For more about the evaluation of
 * policy types, see Evaluating policies in the IAM User Guide. The list of policies returned by the operation depends
 * on the ARN of the identity that you provide. User – The list of policies includes the managed and inline policies
 * that are attached to the user directly. The list also includes any additional managed and inline policies that are
 * attached to the group to which the user belongs. Group – The list of policies includes only the managed and inline
 * policies that are attached to the group directly. Policies that are attached to the group’s user are not included.
 * Role – The list of policies includes only the managed and inline policies that are attached to the role. For each
 * managed policy, this operation returns the ARN and policy name. For each inline policy, it returns the policy name
 * and the entity to which it is attached. Inline policies do not have an ARN. For more information about these policy
 * types, see Managed policies and inline policies in the IAM User Guide. Policies that are attached to users and roles
 * as permissions boundaries are not returned. To view which managed policy is currently used to set the permissions
 * boundary for a user or role, use the GetUser or GetRole operations.
 */
final class ListPoliciesGrantingServiceAccessOperation implements OperationInterface
{
    public const NAME = 'ListPoliciesGrantingServiceAccess';
    public const ID = 'com.amazonaws.iam#ListPoliciesGrantingServiceAccess';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = ListPoliciesGrantingServiceAccessRequest::class;
    public const OUTPUT_CLASS = ListPoliciesGrantingServiceAccessResponse::class;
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
    public const TARGET = 'ListPoliciesGrantingServiceAccess';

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
            id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccess',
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
        return ListPoliciesGrantingServiceAccessRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ListPoliciesGrantingServiceAccessResponse::schema();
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
        return ListPoliciesGrantingServiceAccessRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ListPoliciesGrantingServiceAccessResponse::fromMembers($members);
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
