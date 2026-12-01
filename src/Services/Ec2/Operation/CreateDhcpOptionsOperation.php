<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateDhcpOptionsRequest;
use Aws\Services\Ec2\Output\CreateDhcpOptionsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a custom set of DHCP options. After you create a DHCP option set, you associate it with a VPC. After you
 * associate a DHCP option set with a VPC, all existing and newly launched instances in the VPC use this set of DHCP
 * options. The following are the individual DHCP options you can specify. For more information, see DHCP option sets in
 * the Amazon VPC User Guide. domain-name - If you're using AmazonProvidedDNS in us-east-1, specify ec2.internal. If
 * you're using AmazonProvidedDNS in any other Region, specify region.compute.internal. Otherwise, specify a custom
 * domain name. This value is used to complete unqualified DNS hostnames. Some Linux operating systems accept multiple
 * domain names separated by spaces. However, Windows and other Linux operating systems treat the value as a single
 * domain, which results in unexpected behavior. If your DHCP option set is associated with a VPC that has instances
 * running operating systems that treat the value as a single domain, specify only one domain name. domain-name-servers
 * - The IP addresses of up to four DNS servers, or AmazonProvidedDNS. To specify multiple domain name servers in a
 * single parameter, separate the IP addresses using commas. To have your instances receive custom DNS hostnames as
 * specified in domain-name, you must specify a custom DNS server. ntp-servers - The IP addresses of up to eight Network
 * Time Protocol (NTP) servers (four IPv4 addresses and four IPv6 addresses). netbios-name-servers - The IP addresses of
 * up to four NetBIOS name servers. netbios-node-type - The NetBIOS node type (1, 2, 4, or 8). We recommend that you
 * specify 2. Broadcast and multicast are not supported. For more information about NetBIOS node types, see RFC 2132.
 * ipv6-address-preferred-lease-time - A value (in seconds, minutes, hours, or years) for how frequently a running
 * instance with an IPv6 assigned to it goes through DHCPv6 lease renewal. Acceptable values are between 140 and
 * 2147483647 seconds (approximately 68 years). If no value is entered, the default lease time is 140 seconds. If you
 * use long-term addressing for EC2 instances, you can increase the lease time and avoid frequent lease renewal
 * requests. Lease renewal typically occurs when half of the lease time has elapsed.
 */
final class CreateDhcpOptionsOperation implements OperationInterface
{
    public const NAME = 'CreateDhcpOptions';
    public const ID = 'com.amazonaws.ec2#CreateDhcpOptions';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateDhcpOptionsRequest::class;
    public const OUTPUT_CLASS = CreateDhcpOptionsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateDhcpOptions';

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
            id: 'com.amazonaws.ec2#CreateDhcpOptions',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateDhcpOptionsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateDhcpOptionsResult::schema();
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
        return CreateDhcpOptionsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateDhcpOptionsResult::fromMembers($members);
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
