<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyIdFormatRequest;
use Aws\Services\Ec2\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies the ID format for the specified resource on a per-Region basis. You can specify that resources should
 * receive longer IDs (17-character IDs) when they are created. This request can only be used to modify longer ID
 * settings for resource types that are within the opt-in period. Resources currently in their opt-in period include:
 * bundle | conversion-task | customer-gateway | dhcp-options | elastic-ip-allocation | elastic-ip-association |
 * export-task | flow-log | image | import-task | internet-gateway | network-acl | network-acl-association |
 * network-interface | network-interface-attachment | prefix-list | route-table | route-table-association |
 * security-group | subnet | subnet-cidr-block-association | vpc | vpc-cidr-block-association | vpc-endpoint |
 * vpc-peering-connection | vpn-connection | vpn-gateway. This setting applies to the IAM user who makes the request; it
 * does not apply to the entire Amazon Web Services account. By default, an IAM user defaults to the same settings as
 * the root user. If you're using this action as the root user, then these settings apply to the entire account, unless
 * an IAM user explicitly overrides these settings for themselves. For more information, see Resource IDs in the Amazon
 * Elastic Compute Cloud User Guide. Resources created with longer IDs are visible to all IAM roles and users,
 * regardless of these settings and provided that they have permission to use the relevant Describe command for the
 * resource type.
 */
final class ModifyIdFormatOperation implements OperationInterface
{
    public const NAME = 'ModifyIdFormat';
    public const ID = 'com.amazonaws.ec2#ModifyIdFormat';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyIdFormatRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyIdFormat';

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
            id: 'com.amazonaws.ec2#ModifyIdFormat',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyIdFormatRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return Unit::schema();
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
        return ModifyIdFormatRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return Unit::fromMembers($members);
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
