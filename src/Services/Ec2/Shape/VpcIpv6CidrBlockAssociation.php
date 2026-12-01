<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes an IPv6 CIDR block associated with a VPC.
 */
final class VpcIpv6CidrBlockAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpcIpv6CidrBlockAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATION_ID;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_STATE;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_IPV6_POOL;
    private static Schema $SCHEMA_IPV6_ADDRESS_ATTRIBUTE;
    private static Schema $SCHEMA_IP_SOURCE;

    public readonly ?Ipv6AddressAttribute $ipv6AddressAttribute;
    public readonly ?IpSource $ipSource;

    /**
     * @param ?string $associationId The association ID for the IPv6 CIDR block.
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block.
     * @param ?VpcCidrBlockState $ipv6CidrBlockState Information about the state of the CIDR block.
     * @param ?string $networkBorderGroup The name of the unique set of Availability Zones, Local Zones, or Wavelength Zones
     *        from which Amazon Web Services advertises IP addresses, for example, us-east-1-wl1-bos-wlz-1.
     * @param ?string $ipv6Pool The ID of the IPv6 address pool from which the IPv6 CIDR block is allocated.
     * @param ?Ipv6AddressAttribute $ipv6AddressAttribute Public IPv6 addresses are those advertised on the internet from
     *        Amazon Web Services. Private IP addresses are not and cannot be advertised on the internet from Amazon Web
     * Services.
     * @param ?IpSource $ipSource The source that allocated the IP address space. byoip or amazon indicates public IP
     *        address space allocated by Amazon or space that you have allocated with Bring your own IP (BYOIP). none
     * indicates
     *        private space.
     */
    public function __construct(
        public readonly ?string $associationId = null,
        public readonly ?string $ipv6CidrBlock = null,
        public readonly ?VpcCidrBlockState $ipv6CidrBlockState = null,
        public readonly ?string $networkBorderGroup = null,
        public readonly ?string $ipv6Pool = null,
        Ipv6AddressAttribute|string|null $ipv6AddressAttribute = null,
        IpSource|string|null $ipSource = null
    ) {
        $this->ipv6AddressAttribute = $ipv6AddressAttribute === null || $ipv6AddressAttribute instanceof Ipv6AddressAttribute ? $ipv6AddressAttribute : Ipv6AddressAttribute::fromValue($ipv6AddressAttribute);
        $this->ipSource = $ipSource === null || $ipSource instanceof IpSource ? $ipSource : IpSource::fromValue($ipSource);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcIpv6CidrBlockAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[1];
        self::$SCHEMA_IPV6_CIDR_BLOCK_STATE = $m[2];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[3];
        self::$SCHEMA_IPV6_POOL = $m[4];
        self::$SCHEMA_IPV6_ADDRESS_ATTRIBUTE = $m[5];
        self::$SCHEMA_IP_SOURCE = $m[6];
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
        if (isset($this->associationId)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_ID, $this->associationId, 0);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 1);
        }
        if (isset($this->ipv6CidrBlockState)) {
            $serializer->serializeStruct(self::$SCHEMA_IPV6_CIDR_BLOCK_STATE, $this->ipv6CidrBlockState, 2);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 3);
        }
        if (isset($this->ipv6Pool)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_POOL, $this->ipv6Pool, 4);
        }
        if (isset($this->ipv6AddressAttribute)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_ADDRESS_ATTRIBUTE, $this->ipv6AddressAttribute->value, 5);
        }
        if (isset($this->ipSource)) {
            $serializer->serializeString(self::$SCHEMA_IP_SOURCE, $this->ipSource->value, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->associationId,
            1 => $this->ipv6CidrBlock,
            2 => $this->ipv6CidrBlockState,
            3 => $this->networkBorderGroup,
            4 => $this->ipv6Pool,
            5 => $this->ipv6AddressAttribute,
            6 => $this->ipSource,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->associationId,
            $this->ipv6CidrBlock,
            $this->ipv6CidrBlockState,
            $this->networkBorderGroup,
            $this->ipv6Pool,
            $this->ipv6AddressAttribute,
            $this->ipSource
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
