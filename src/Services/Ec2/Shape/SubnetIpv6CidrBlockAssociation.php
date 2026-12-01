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
 * Describes an association between a subnet and an IPv6 CIDR block.
 */
final class SubnetIpv6CidrBlockAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SubnetIpv6CidrBlockAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATION_ID;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_STATE;
    private static Schema $SCHEMA_IPV6_ADDRESS_ATTRIBUTE;
    private static Schema $SCHEMA_IP_SOURCE;

    public readonly ?Ipv6AddressAttribute $ipv6AddressAttribute;
    public readonly ?IpSource $ipSource;

    /**
     * @param ?string $associationId The ID of the association.
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block.
     * @param ?SubnetCidrBlockState $ipv6CidrBlockState The state of the CIDR block.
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
        public readonly ?SubnetCidrBlockState $ipv6CidrBlockState = null,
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
        $s = Schemas::subnetIpv6CidrBlockAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[1];
        self::$SCHEMA_IPV6_CIDR_BLOCK_STATE = $m[2];
        self::$SCHEMA_IPV6_ADDRESS_ATTRIBUTE = $m[3];
        self::$SCHEMA_IP_SOURCE = $m[4];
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
        if (isset($this->ipv6AddressAttribute)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_ADDRESS_ATTRIBUTE, $this->ipv6AddressAttribute->value, 3);
        }
        if (isset($this->ipSource)) {
            $serializer->serializeString(self::$SCHEMA_IP_SOURCE, $this->ipSource->value, 4);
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
            3 => $this->ipv6AddressAttribute,
            4 => $this->ipSource,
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
            $this->ipv6AddressAttribute,
            $this->ipSource
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
