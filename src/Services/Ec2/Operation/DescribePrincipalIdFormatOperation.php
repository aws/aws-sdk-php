<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribePrincipalIdFormatRequest;
use Aws\Services\Ec2\Output\DescribePrincipalIdFormatResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the ID format settings for the root user and all IAM roles and IAM users that have explicitly specified a
 * longer ID (17-character ID) preference. By default, all IAM roles and IAM users default to the same ID settings as
 * the root user, unless they explicitly override the settings. This request is useful for identifying those IAM users
 * and IAM roles that have overridden the default ID settings. The following resource types support longer IDs: bundle |
 * conversion-task | customer-gateway | dhcp-options | elastic-ip-allocation | elastic-ip-association | export-task |
 * flow-log | image | import-task | instance | internet-gateway | network-acl | network-acl-association |
 * network-interface | network-interface-attachment | prefix-list | reservation | route-table | route-table-association
 * | security-group | snapshot | subnet | subnet-cidr-block-association | volume | vpc | vpc-cidr-block-association |
 * vpc-endpoint | vpc-peering-connection | vpn-connection | vpn-gateway.
 */
final class DescribePrincipalIdFormatOperation implements OperationInterface
{
    public const NAME = 'DescribePrincipalIdFormat';
    public const ID = 'com.amazonaws.ec2#DescribePrincipalIdFormat';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribePrincipalIdFormatRequest::class;
    public const OUTPUT_CLASS = DescribePrincipalIdFormatResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribePrincipalIdFormat';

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
            id: 'com.amazonaws.ec2#DescribePrincipalIdFormat',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'Principals',
                    'pageSize' => 'MaxResults'
                ]
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DescribePrincipalIdFormatRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribePrincipalIdFormatResult::schema();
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
        return DescribePrincipalIdFormatRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribePrincipalIdFormatResult::fromMembers($members);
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
