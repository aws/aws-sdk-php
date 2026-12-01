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

final class AssociateSubnetCidrBlockRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociateSubnetCidrBlockRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_IPV6_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPV6_NETMASK_LENGTH;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;

    /**
     * @param ?string $subnetId The ID of your subnet.
     * @param ?string $ipv6IpamPoolId An IPv6 IPAM pool ID.
     * @param ?int $ipv6NetmaskLength An IPv6 netmask length.
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block for your subnet.
     */
    public function __construct(
        public readonly ?string $subnetId = null,
        public readonly ?string $ipv6IpamPoolId = null,
        public readonly ?int $ipv6NetmaskLength = null,
        public readonly ?string $ipv6CidrBlock = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::associateSubnetCidrBlockRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_ID = $m[0];
        self::$SCHEMA_IPV6_IPAM_POOL_ID = $m[1];
        self::$SCHEMA_IPV6_NETMASK_LENGTH = $m[2];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[3];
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
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 0);
        }
        if (isset($this->ipv6IpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_IPAM_POOL_ID, $this->ipv6IpamPoolId, 1);
        }
        if (isset($this->ipv6NetmaskLength)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_NETMASK_LENGTH, $this->ipv6NetmaskLength, 2);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetId,
            1 => $this->ipv6IpamPoolId,
            2 => $this->ipv6NetmaskLength,
            3 => $this->ipv6CidrBlock,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subnetId,
            $this->ipv6IpamPoolId,
            $this->ipv6NetmaskLength,
            $this->ipv6CidrBlock
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
