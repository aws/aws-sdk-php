<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\EnableAwsOrganizationsFeatureRequest;
use Aws\Services\Ec2\Output\EnableAwsOrganizationsFeatureResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Enables the specified feature of the Amazon EC2 integration with Amazon Web Services Organizations for your
 * organization in the specified Amazon Web Services Region. Feature enablement is per Region, so enable the feature in
 * each Region where you want it to apply. Call this operation from the management account or the delegated
 * administrator for Amazon EC2. You must first turn on the integration with EnableAwsOrganizationsManagement. After you
 * enable image organization path stamping, you can see the organization path of the owning account on AMIs that
 * accounts in your organization create in that Region. For more information, see Manage image organization path
 * stamping in the Amazon EC2 User Guide.
 */
final class EnableAwsOrganizationsFeatureOperation implements OperationInterface
{
    public const NAME = 'EnableAwsOrganizationsFeature';
    public const ID = 'com.amazonaws.ec2#EnableAwsOrganizationsFeature';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = EnableAwsOrganizationsFeatureRequest::class;
    public const OUTPUT_CLASS = EnableAwsOrganizationsFeatureResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'EnableAwsOrganizationsFeature';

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
            id: 'com.amazonaws.ec2#EnableAwsOrganizationsFeature',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return EnableAwsOrganizationsFeatureRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return EnableAwsOrganizationsFeatureResult::schema();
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
        return EnableAwsOrganizationsFeatureRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return EnableAwsOrganizationsFeatureResult::fromMembers($members);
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
