<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Operation;

use Aws\Services\Iam\Exception\IamException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\ServiceNotSupportedException;
use Aws\Services\Iam\Input\ListServiceSpecificCredentialsRequest;
use Aws\Services\Iam\Output\ListServiceSpecificCredentialsResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns information about the service-specific credentials associated with the specified IAM user. If none exists,
 * the operation returns an empty list. The service-specific credentials returned by this operation are used only for
 * authenticating the IAM user to a specific service. For more information about using service-specific credentials to
 * authenticate to an Amazon Web Services service, refer to the following docs: For service-specific credentials with
 * CodeCommit, refer to IAM credentials for CodeCommit: Git credentials, SSH keys, and Amazon Web Services access keys
 * in the IAM User Guide. For service-specific credentials with Amazon Keyspaces (for Apache Cassandra), refer to Use
 * IAM with Amazon Keyspaces (for Apache Cassandra) in the IAM User Guide. For services that support long-term API keys,
 * refer to API keys for Amazon Web Services services in the IAM User Guide.
 */
final class ListServiceSpecificCredentialsOperation implements OperationInterface
{
    public const NAME = 'ListServiceSpecificCredentials';
    public const ID = 'com.amazonaws.iam#ListServiceSpecificCredentials';
    public const SERVICE_ID = 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    public const INPUT_CLASS = ListServiceSpecificCredentialsRequest::class;
    public const OUTPUT_CLASS = ListServiceSpecificCredentialsResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.iam#NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntityException' => 'com.amazonaws.iam#NoSuchEntityException',
        'NoSuchEntity' => 'com.amazonaws.iam#NoSuchEntityException',
        'com.amazonaws.iam#ServiceNotSupportedException' => 'com.amazonaws.iam#ServiceNotSupportedException',
        'ServiceNotSupportedException' => 'com.amazonaws.iam#ServiceNotSupportedException',
        'NotSupportedService' => 'com.amazonaws.iam#ServiceNotSupportedException'
    ];
    public const TARGET = 'ListServiceSpecificCredentials';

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
            id: 'com.amazonaws.iam#ListServiceSpecificCredentials',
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
        return ListServiceSpecificCredentialsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ListServiceSpecificCredentialsResponse::schema();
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
            NoSuchEntityException::schema(),
            ServiceNotSupportedException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ListServiceSpecificCredentialsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ListServiceSpecificCredentialsResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.iam#NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntityException' => NoSuchEntityException::schema(),
            'NoSuchEntity' => NoSuchEntityException::schema(),
            'com.amazonaws.iam#ServiceNotSupportedException' => ServiceNotSupportedException::schema(),
            'ServiceNotSupportedException' => ServiceNotSupportedException::schema(),
            'NotSupportedService' => ServiceNotSupportedException::schema(),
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
