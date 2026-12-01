<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeIdFormatRequest;
use Aws\Services\Ec2\Output\DescribeIdFormatResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the ID format settings for your resources on a per-Region basis, for example, to view which resource types
 * are enabled for longer IDs. This request only returns information about resource types whose ID formats can be
 * modified; it does not return information about other resource types. The following resource types support longer IDs:
 * bundle | conversion-task | customer-gateway | dhcp-options | elastic-ip-allocation | elastic-ip-association |
 * export-task | flow-log | image | import-task | instance | internet-gateway | network-acl | network-acl-association |
 * network-interface | network-interface-attachment | prefix-list | reservation | route-table | route-table-association
 * | security-group | snapshot | subnet | subnet-cidr-block-association | volume | vpc | vpc-cidr-block-association |
 * vpc-endpoint | vpc-peering-connection | vpn-connection | vpn-gateway. These settings apply to the IAM user who makes
 * the request; they do not apply to the entire Amazon Web Services account. By default, an IAM user defaults to the
 * same settings as the root user, unless they explicitly override the settings by running the ModifyIdFormat command.
 * Resources created with longer IDs are visible to all IAM users, regardless of these settings and provided that they
 * have permission to use the relevant Describe command for the resource type.
 */
final class DescribeIdFormatOperation implements OperationInterface
{
    public const NAME = 'DescribeIdFormat';
    public const ID = 'com.amazonaws.ec2#DescribeIdFormat';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeIdFormatRequest::class;
    public const OUTPUT_CLASS = DescribeIdFormatResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeIdFormat';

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
            id: 'com.amazonaws.ec2#DescribeIdFormat',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DescribeIdFormatRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeIdFormatResult::schema();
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
        return DescribeIdFormatRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeIdFormatResult::fromMembers($members);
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
