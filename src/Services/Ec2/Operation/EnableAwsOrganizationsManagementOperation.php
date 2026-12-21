<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\EnableAwsOrganizationsManagementRequest;
use Aws\Services\Ec2\Output\EnableAwsOrganizationsManagementResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Enables the Amazon EC2 integration with Amazon Web Services Organizations for your organization in the specified
 * Amazon Web Services Region. Call this operation from the management account, after you enable trusted access for the
 * service principal organizations.ec2.amazonaws.com in Amazon Web Services Organizations. This operation creates the
 * service-linked role AWSServiceRoleForEC2Organizations in the management account if it doesn't exist yet. No feature
 * is enabled by default. To enable image organization path stamping in the same call, pass
 * image-organization-path-stamping in the Features parameter. For more information, see Set up the Amazon EC2
 * integration with Amazon Web Services Organizations in the Amazon EC2 User Guide.
 */
final class EnableAwsOrganizationsManagementOperation implements OperationInterface
{
    public const NAME = 'EnableAwsOrganizationsManagement';
    public const ID = 'com.amazonaws.ec2#EnableAwsOrganizationsManagement';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = EnableAwsOrganizationsManagementRequest::class;
    public const OUTPUT_CLASS = EnableAwsOrganizationsManagementResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'EnableAwsOrganizationsManagement';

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
        return Ec2Exception::class;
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
            id: 'com.amazonaws.ec2#EnableAwsOrganizationsManagement',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return EnableAwsOrganizationsManagementRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return EnableAwsOrganizationsManagementResult::schema();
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
        return [];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return EnableAwsOrganizationsManagementRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return EnableAwsOrganizationsManagementResult::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return null;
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
