<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\AccountNotManagementOrDelegatedAdministratorException;
use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\OrganizationNotFoundException;
use Aws\Services\Iam\Exception\OrganizationNotInAllFeaturesModeException;
use Aws\Services\Iam\Exception\ServiceAccessNotEnabledException;
use Aws\Services\Iam\Input\ListOrganizationsFeaturesRequest;
use Aws\Services\Iam\Output\ListOrganizationsFeaturesResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Lists the centralized root access features enabled for your organization. For more information, see Centrally manage
 * root access for member accounts.
 */
final class ListOrganizationsFeaturesOperation implements OperationInterface
{
    public const NAME = 'ListOrganizationsFeatures';
    public const ID = 'com.amazonaws.iam#ListOrganizationsFeatures';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = ListOrganizationsFeaturesRequest::class;
    public const OUTPUT_CLASS = ListOrganizationsFeaturesResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#AccountNotManagementOrDelegatedAdministratorException' => 'com.amazonaws.iam#AccountNotManagementOrDelegatedAdministratorException',
        'AccountNotManagementOrDelegatedAdministratorException' => 'com.amazonaws.iam#AccountNotManagementOrDelegatedAdministratorException',
        'com.amazonaws.iam#OrganizationNotFoundException' => 'com.amazonaws.iam#OrganizationNotFoundException',
        'OrganizationNotFoundException' => 'com.amazonaws.iam#OrganizationNotFoundException',
        'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException' => 'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException',
        'OrganizationNotInAllFeaturesModeException' => 'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException',
        'com.amazonaws.iam#ServiceAccessNotEnabledException' => 'com.amazonaws.iam#ServiceAccessNotEnabledException',
        'ServiceAccessNotEnabledException' => 'com.amazonaws.iam#ServiceAccessNotEnabledException'
    ];
    public const TARGET = 'ListOrganizationsFeatures';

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
            id: 'com.amazonaws.iam#ListOrganizationsFeatures',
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
        return ListOrganizationsFeaturesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ListOrganizationsFeaturesResponse::schema();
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
            AccountNotManagementOrDelegatedAdministratorException::schema(),
            OrganizationNotFoundException::schema(),
            OrganizationNotInAllFeaturesModeException::schema(),
            ServiceAccessNotEnabledException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ListOrganizationsFeaturesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ListOrganizationsFeaturesResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#AccountNotManagementOrDelegatedAdministratorException' => AccountNotManagementOrDelegatedAdministratorException::schema(),
            'AccountNotManagementOrDelegatedAdministratorException' => AccountNotManagementOrDelegatedAdministratorException::schema(),
            'com.amazonaws.iam#OrganizationNotFoundException' => OrganizationNotFoundException::schema(),
            'OrganizationNotFoundException' => OrganizationNotFoundException::schema(),
            'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException' => OrganizationNotInAllFeaturesModeException::schema(),
            'OrganizationNotInAllFeaturesModeException' => OrganizationNotInAllFeaturesModeException::schema(),
            'com.amazonaws.iam#ServiceAccessNotEnabledException' => ServiceAccessNotEnabledException::schema(),
            'ServiceAccessNotEnabledException' => ServiceAccessNotEnabledException::schema(),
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
