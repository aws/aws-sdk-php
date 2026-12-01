<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AssignIpv6AddressesRequest;
use Aws\Services\Ec2\Output\AssignIpv6AddressesResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Assigns the specified IPv6 addresses to the specified network interface. You can specify specific IPv6 addresses, or
 * you can specify the number of IPv6 addresses to be automatically assigned from the subnet's IPv6 CIDR block range.
 * You can assign as many IPv6 addresses to a network interface as you can assign private IPv4 addresses, and the limit
 * varies by instance type. You must specify either the IPv6 addresses or the IPv6 address count in the request. You can
 * optionally use Prefix Delegation on the network interface. You must specify either the IPV6 Prefix Delegation
 * prefixes, or the IPv6 Prefix Delegation count. For information, see Assigning prefixes to network interfaces in the
 * Amazon EC2 User Guide.
 */
final class AssignIpv6AddressesOperation implements OperationInterface
{
    public const NAME = 'AssignIpv6Addresses';
    public const ID = 'com.amazonaws.ec2#AssignIpv6Addresses';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AssignIpv6AddressesRequest::class;
    public const OUTPUT_CLASS = AssignIpv6AddressesResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AssignIpv6Addresses';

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
            id: 'com.amazonaws.ec2#AssignIpv6Addresses',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AssignIpv6AddressesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AssignIpv6AddressesResult::schema();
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
        return AssignIpv6AddressesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AssignIpv6AddressesResult::fromMembers($members);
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
