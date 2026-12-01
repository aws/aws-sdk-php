<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AssociateVpcCidrBlockRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociateVpcCidrBlockRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_IPV6_POOL;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV4_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPV4_NETMASK_LENGTH;
    private static Schema $SCHEMA_IPV6_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPV6_NETMASK_LENGTH;
    private static Schema $SCHEMA_AMAZON_PROVIDED_IPV6_CIDR_BLOCK;

    /**
     * @param ?string $vpcId The ID of the VPC.
     * @param ?string $cidrBlock An IPv4 CIDR block to associate with the VPC.
     * @param ?string $ipv6CidrBlockNetworkBorderGroup The name of the location from which we advertise the IPV6 CIDR block.
     *        Use this parameter to limit the CIDR block to this location. You must set AmazonProvidedIpv6CidrBlock to true
     * to use
     *        this parameter. You can have one IPv6 CIDR block association per network border group.
     * @param ?string $ipv6Pool The ID of an IPv6 address pool from which to allocate the IPv6 CIDR block.
     * @param ?string $ipv6CidrBlock An IPv6 CIDR block from the IPv6 address pool. You must also specify Ipv6Pool in the
     *        request. To let Amazon choose the IPv6 CIDR block for you, omit this parameter.
     * @param ?string $ipv4IpamPoolId Associate a CIDR allocated from an IPv4 IPAM pool to a VPC. For more information about
     *        Amazon VPC IP Address Manager (IPAM), see What is IPAM? in the Amazon VPC IPAM User Guide.
     * @param ?int $ipv4NetmaskLength The netmask length of the IPv4 CIDR you would like to associate from an Amazon VPC IP
     *        Address Manager (IPAM) pool. For more information about IPAM, see What is IPAM? in the Amazon VPC IPAM User
     * Guide.
     * @param ?string $ipv6IpamPoolId Associates a CIDR allocated from an IPv6 IPAM pool to a VPC. For more information
     *        about Amazon VPC IP Address Manager (IPAM), see What is IPAM? in the Amazon VPC IPAM User Guide.
     * @param ?int $ipv6NetmaskLength The netmask length of the IPv6 CIDR you would like to associate from an Amazon VPC IP
     *        Address Manager (IPAM) pool. For more information about IPAM, see What is IPAM? in the Amazon VPC IPAM User
     * Guide.
     * @param ?bool $amazonProvidedIpv6CidrBlock Requests an Amazon-provided IPv6 CIDR block with a /56 prefix length for
     *        the VPC. You cannot specify the range of IPv6 addresses or the size of the CIDR block.
     */
    public function __construct(
        public readonly ?string $vpcId = null,
        public readonly ?string $cidrBlock = null,
        public readonly ?string $ipv6CidrBlockNetworkBorderGroup = null,
        public readonly ?string $ipv6Pool = null,
        public readonly ?string $ipv6CidrBlock = null,
        public readonly ?string $ipv4IpamPoolId = null,
        public readonly ?int $ipv4NetmaskLength = null,
        public readonly ?string $ipv6IpamPoolId = null,
        public readonly ?int $ipv6NetmaskLength = null,
        public readonly ?bool $amazonProvidedIpv6CidrBlock = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::associateVpcCidrBlockRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ID = $m[0];
        self::$SCHEMA_CIDR_BLOCK = $m[1];
        self::$SCHEMA_IPV6_CIDR_BLOCK_NETWORK_BORDER_GROUP = $m[2];
        self::$SCHEMA_IPV6_POOL = $m[3];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[4];
        self::$SCHEMA_IPV4_IPAM_POOL_ID = $m[5];
        self::$SCHEMA_IPV4_NETMASK_LENGTH = $m[6];
        self::$SCHEMA_IPV6_IPAM_POOL_ID = $m[7];
        self::$SCHEMA_IPV6_NETMASK_LENGTH = $m[8];
        self::$SCHEMA_AMAZON_PROVIDED_IPV6_CIDR_BLOCK = $m[9];
        return self::$SCHEMA = $s;
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 0);
        }
        if (isset($this->cidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_BLOCK, $this->cidrBlock, 1);
        }
        if (isset($this->ipv6CidrBlockNetworkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK_NETWORK_BORDER_GROUP, $this->ipv6CidrBlockNetworkBorderGroup, 2);
        }
        if (isset($this->ipv6Pool)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_POOL, $this->ipv6Pool, 3);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 4);
        }
        if (isset($this->ipv4IpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_IPAM_POOL_ID, $this->ipv4IpamPoolId, 5);
        }
        if (isset($this->ipv4NetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV4_NETMASK_LENGTH, $this->ipv4NetmaskLength, 6);
        }
        if (isset($this->ipv6IpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_IPAM_POOL_ID, $this->ipv6IpamPoolId, 7);
        }
        if (isset($this->ipv6NetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_NETMASK_LENGTH, $this->ipv6NetmaskLength, 8);
        }
        if (isset($this->amazonProvidedIpv6CidrBlock)) {
            $serializer->serializeBoolean(self::$SCHEMA_AMAZON_PROVIDED_IPV6_CIDR_BLOCK, $this->amazonProvidedIpv6CidrBlock, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcId,
            1 => $this->cidrBlock,
            2 => $this->ipv6CidrBlockNetworkBorderGroup,
            3 => $this->ipv6Pool,
            4 => $this->ipv6CidrBlock,
            5 => $this->ipv4IpamPoolId,
            6 => $this->ipv4NetmaskLength,
            7 => $this->ipv6IpamPoolId,
            8 => $this->ipv6NetmaskLength,
            9 => $this->amazonProvidedIpv6CidrBlock,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcId,
            $this->cidrBlock,
            $this->ipv6CidrBlockNetworkBorderGroup,
            $this->ipv6Pool,
            $this->ipv6CidrBlock,
            $this->ipv4IpamPoolId,
            $this->ipv4NetmaskLength,
            $this->ipv6IpamPoolId,
            $this->ipv6NetmaskLength,
            $this->amazonProvidedIpv6CidrBlock
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
