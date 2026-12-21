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

final class CreateVirtualEdgeNetworkGatewayAllowedAdvertisementRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVirtualEdgeNetworkGatewayAllowedAdvertisementRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV4_NETMASK_LENGTH;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_NETMASK_LENGTH;
    private static Schema $SCHEMA_TYPES;

    /**
     * @param ?string $virtualEdgeNetworkGatewayId The ID of the virtual edge network gateway.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $ipamPoolId The ID of the IPAM pool that manages the CIDR block to advertise. If you specify
     *        IpamPoolId, you must also specify Ipv4CidrBlock or Ipv6CidrBlock.
     * @param ?string $ipv4CidrBlock The IPv4 CIDR block that the virtual edge network gateway is allowed to advertise. The
     *        CIDR block must be within a CIDR provisioned to the IPAM pool that you specify in IpamPoolId, and its prefix
     * length
     *        must be /24 or shorter. The CIDR block must not overlap with an existing allowed advertisement from the same
     * IPAM
     *        pool in the same Availability Zone.
     * @param ?int $ipv4NetmaskLength The netmask length of the IPv4 CIDR block for Amazon to allocate. Valid values are
     *        from 28 to 30. You can't specify Ipv4NetmaskLength with IpamPoolId or a CIDR block. When you specify a netmask
     *        length, the only supported type is internet.
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block that the virtual edge network gateway is allowed to advertise. The
     *        CIDR block must be within a CIDR provisioned to the IPAM pool that you specify in IpamPoolId, and its prefix
     * length
     *        must be /48 or shorter. The CIDR block must not overlap with an existing allowed advertisement from the same
     * IPAM
     *        pool in the same Availability Zone.
     * @param ?int $ipv6NetmaskLength The netmask length of the IPv6 CIDR block for Amazon to allocate. Valid values are
     *        from 52 to 64. You can't specify Ipv6NetmaskLength with IpamPoolId or a CIDR block. When you specify a netmask
     *        length, the only supported type is internet.
     * @param list<\Aws\Services\Ec2\Shape\VirtualEdgeNetworkGatewayAllowedAdvertisementType>|null $types
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkGatewayId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $ipamPoolId = null,
        public readonly ?string $ipv4CidrBlock = null,
        public readonly ?int $ipv4NetmaskLength = null,
        public readonly ?string $ipv6CidrBlock = null,
        public readonly ?int $ipv6NetmaskLength = null,
        public readonly ?array $types = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVirtualEdgeNetworkGatewayAllowedAdvertisementRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_IPAM_POOL_ID = $m[2];
        self::$SCHEMA_IPV4_CIDR_BLOCK = $m[3];
        self::$SCHEMA_IPV4_NETMASK_LENGTH = $m[4];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[5];
        self::$SCHEMA_IPV6_NETMASK_LENGTH = $m[6];
        self::$SCHEMA_TYPES = $m[7];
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
        if (isset($this->virtualEdgeNetworkGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID, $this->virtualEdgeNetworkGatewayId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 2);
        }
        if (isset($this->ipv4CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_CIDR_BLOCK, $this->ipv4CidrBlock, 3);
        }
        if (isset($this->ipv4NetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV4_NETMASK_LENGTH, $this->ipv4NetmaskLength, 4);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 5);
        }
        if (isset($this->ipv6NetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_NETMASK_LENGTH, $this->ipv6NetmaskLength, 6);
        }
        if (isset($this->types)) {
            $serializer->serializeList(self::$SCHEMA_TYPES, $this->types, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualEdgeNetworkGatewayId,
            1 => $this->dryRun,
            2 => $this->ipamPoolId,
            3 => $this->ipv4CidrBlock,
            4 => $this->ipv4NetmaskLength,
            5 => $this->ipv6CidrBlock,
            6 => $this->ipv6NetmaskLength,
            7 => $this->types,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->virtualEdgeNetworkGatewayId,
            $this->dryRun,
            $this->ipamPoolId,
            $this->ipv4CidrBlock,
            $this->ipv4NetmaskLength,
            $this->ipv6CidrBlock,
            $this->ipv6NetmaskLength,
            $this->types
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
