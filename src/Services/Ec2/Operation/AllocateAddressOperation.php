<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AllocateAddressRequest;
use Aws\Services\Ec2\Output\AllocateAddressResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Allocates an Elastic IP address to your Amazon Web Services account. After you allocate the Elastic IP address you
 * can associate it with an instance or network interface. After you release an Elastic IP address, it is released to
 * the IP address pool and can be allocated to a different Amazon Web Services account. You can allocate an Elastic IP
 * address from one of the following address pools: Amazon's pool of IPv4 addresses Public IPv4 address range that you
 * own and bring to your Amazon Web Services account using Bring Your Own IP Addresses (BYOIP) An IPv4 IPAM pool with an
 * Amazon-provided or BYOIP public IPv4 address range IPv4 addresses from your on-premises network made available for
 * use with an Outpost using a customer-owned IP address pool (CoIP pool) For more information, see Elastic IP Addresses
 * in the Amazon EC2 User Guide. If you release an Elastic IP address, you might be able to recover it. You cannot
 * recover an Elastic IP address that you released after it is allocated to another Amazon Web Services account. To
 * attempt to recover an Elastic IP address that you released, specify it in this operation. You can allocate a carrier
 * IP address which is a public IP address from a telecommunication carrier, to a network interface which resides in a
 * subnet in a Wavelength Zone (for example an EC2 instance).
 */
final class AllocateAddressOperation implements OperationInterface
{
    public const NAME = 'AllocateAddress';
    public const ID = 'com.amazonaws.ec2#AllocateAddress';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AllocateAddressRequest::class;
    public const OUTPUT_CLASS = AllocateAddressResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AllocateAddress';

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
            id: 'com.amazonaws.ec2#AllocateAddress',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AllocateAddressRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AllocateAddressResult::schema();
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
        return AllocateAddressRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AllocateAddressResult::fromMembers($members);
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
