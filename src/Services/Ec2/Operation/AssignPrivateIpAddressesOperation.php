<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AssignPrivateIpAddressesRequest;
use Aws\Services\Ec2\Output\AssignPrivateIpAddressesResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Assigns the specified secondary private IP addresses to the specified network interface. You can specify specific
 * secondary IP addresses, or you can specify the number of secondary IP addresses to be automatically assigned from the
 * subnet's CIDR block range. The number of secondary IP addresses that you can assign to an instance varies by instance
 * type. For more information about Elastic IP addresses, see Elastic IP Addresses in the Amazon EC2 User Guide. When
 * you move a secondary private IP address to another network interface, any Elastic IP address that is associated with
 * the IP address is also moved. Remapping an IP address is an asynchronous operation. When you move an IP address from
 * one network interface to another, check network/interfaces/macs/mac/local-ipv4s in the instance metadata to confirm
 * that the remapping is complete. You must specify either the IP addresses or the IP address count in the request. You
 * can optionally use Prefix Delegation on the network interface. You must specify either the IPv4 Prefix Delegation
 * prefixes, or the IPv4 Prefix Delegation count. For information, see Assigning prefixes to network interfaces in the
 * Amazon EC2 User Guide.
 */
final class AssignPrivateIpAddressesOperation implements OperationInterface
{
    public const NAME = 'AssignPrivateIpAddresses';
    public const ID = 'com.amazonaws.ec2#AssignPrivateIpAddresses';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AssignPrivateIpAddressesRequest::class;
    public const OUTPUT_CLASS = AssignPrivateIpAddressesResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AssignPrivateIpAddresses';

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
            id: 'com.amazonaws.ec2#AssignPrivateIpAddresses',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AssignPrivateIpAddressesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AssignPrivateIpAddressesResult::schema();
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
        return AssignPrivateIpAddressesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AssignPrivateIpAddressesResult::fromMembers($members);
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
