<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\CallerIsNotManagementAccountException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\OrganizationLevelResourcesExistException;
use Aws\Services\Iam\Exception\OrganizationNotFoundException;
use Aws\Services\Iam\Exception\OrganizationNotInAllFeaturesModeException;
use Aws\Services\Iam\Exception\ServiceAccessNotEnabledException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Input\DisableOrganizationLevelResourcesRequest;
use Aws\Services\Iam\Output\DisableOrganizationLevelResourcesResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Disables your organization's ability to create organization-level resources. An organization-level resource is an IAM
 * resource that your organization owns instead of an individual Amazon Web Services account owning it. After you
 * disable this capability, your organization returns to its default state and cannot create organization-level
 * resources until the management account enables the capability again. The organization-level resources that this
 * capability governs include workload identity providers and workload identity templates that you create with a
 * ResourceScope of ORGANIZATION. Delete your organization's organization-level resources before you call this
 * operation. If any organization-level resource still exists, IAM rejects the request with
 * OrganizationLevelResourcesExistException. To delete an organization-scoped workload identity provider or workload
 * identity template, see DeleteWorkloadIdentityProvider and DeleteWorkloadIdentityTemplate. This operation acts on the
 * organization that the calling account belongs to. Only the management account of that organization can call this
 * operation. A delegated administrator for IAM cannot call it.
 */
final class DisableOrganizationLevelResourcesOperation implements OperationInterface
{
    public const NAME = 'DisableOrganizationLevelResources';
    public const ID = 'com.amazonaws.iam#DisableOrganizationLevelResources';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = DisableOrganizationLevelResourcesRequest::class;
    public const OUTPUT_CLASS = DisableOrganizationLevelResourcesResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#CallerIsNotManagementAccountException' => 'com.amazonaws.iam#CallerIsNotManagementAccountException',
        'CallerIsNotManagementAccountException' => 'com.amazonaws.iam#CallerIsNotManagementAccountException',
        'com.amazonaws.iam#OrganizationLevelResourcesExistException' => 'com.amazonaws.iam#OrganizationLevelResourcesExistException',
        'OrganizationLevelResourcesExistException' => 'com.amazonaws.iam#OrganizationLevelResourcesExistException',
        'com.amazonaws.iam#OrganizationNotFoundException' => 'com.amazonaws.iam#OrganizationNotFoundException',
        'OrganizationNotFoundException' => 'com.amazonaws.iam#OrganizationNotFoundException',
        'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException' => 'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException',
        'OrganizationNotInAllFeaturesModeException' => 'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException',
        'com.amazonaws.iam#ServiceAccessNotEnabledException' => 'com.amazonaws.iam#ServiceAccessNotEnabledException',
        'ServiceAccessNotEnabledException' => 'com.amazonaws.iam#ServiceAccessNotEnabledException',
        'com.amazonaws.iam#ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailureException' => 'com.amazonaws.iam#ServiceFailureException',
        'ServiceFailure' => 'com.amazonaws.iam#ServiceFailureException'
    ];
    public const TARGET = 'DisableOrganizationLevelResources';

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
            id: 'com.amazonaws.iam#DisableOrganizationLevelResources',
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
        return DisableOrganizationLevelResourcesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DisableOrganizationLevelResourcesResponse::schema();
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
            CallerIsNotManagementAccountException::schema(),
            OrganizationLevelResourcesExistException::schema(),
            OrganizationNotFoundException::schema(),
            OrganizationNotInAllFeaturesModeException::schema(),
            ServiceAccessNotEnabledException::schema(),
            ServiceFailureException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return DisableOrganizationLevelResourcesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DisableOrganizationLevelResourcesResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#CallerIsNotManagementAccountException' => CallerIsNotManagementAccountException::schema(),
            'CallerIsNotManagementAccountException' => CallerIsNotManagementAccountException::schema(),
            'com.amazonaws.iam#OrganizationLevelResourcesExistException' => OrganizationLevelResourcesExistException::schema(),
            'OrganizationLevelResourcesExistException' => OrganizationLevelResourcesExistException::schema(),
            'com.amazonaws.iam#OrganizationNotFoundException' => OrganizationNotFoundException::schema(),
            'OrganizationNotFoundException' => OrganizationNotFoundException::schema(),
            'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException' => OrganizationNotInAllFeaturesModeException::schema(),
            'OrganizationNotInAllFeaturesModeException' => OrganizationNotInAllFeaturesModeException::schema(),
            'com.amazonaws.iam#ServiceAccessNotEnabledException' => ServiceAccessNotEnabledException::schema(),
            'ServiceAccessNotEnabledException' => ServiceAccessNotEnabledException::schema(),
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
