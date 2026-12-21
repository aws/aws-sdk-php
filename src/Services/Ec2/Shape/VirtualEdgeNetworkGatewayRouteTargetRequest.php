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
 * Describes a target of a virtual edge network gateway route.
 */
final class VirtualEdgeNetworkGatewayRouteTargetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGatewayRouteTargetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_SECONDARY_INTERFACE_ID;
    private static Schema $SCHEMA_IPV4_ADDRESS;
    private static Schema $SCHEMA_IPV6_ADDRESS;
    private static Schema $SCHEMA_WEIGHT;

    /**
     * @param ?string $secondarySubnetId The ID of the secondary subnet.
     * @param ?string $secondaryInterfaceId The ID of the secondary interface.
     * @param ?string $ipv4Address The IPv4 address of the target.
     * @param ?string $ipv6Address The IPv6 address of the target.
     * @param ?int $weight The weight of the target. A weight of 1 sends traffic to the target. A weight of 0 stops sending
     *        traffic to the target. The default is 1.
     */
    public function __construct(
        public readonly ?string $secondarySubnetId = null,
        public readonly ?string $secondaryInterfaceId = null,
        public readonly ?string $ipv4Address = null,
        public readonly ?string $ipv6Address = null,
        public readonly ?int $weight = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkGatewayRouteTargetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[0];
        self::$SCHEMA_SECONDARY_INTERFACE_ID = $m[1];
        self::$SCHEMA_IPV4_ADDRESS = $m[2];
        self::$SCHEMA_IPV6_ADDRESS = $m[3];
        self::$SCHEMA_WEIGHT = $m[4];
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
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 0);
        }
        if (isset($this->secondaryInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_INTERFACE_ID, $this->secondaryInterfaceId, 1);
        }
        if (isset($this->ipv4Address)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_ADDRESS, $this->ipv4Address, 2);
        }
        if (isset($this->ipv6Address)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_ADDRESS, $this->ipv6Address, 3);
        }
        if (isset($this->weight)) {
            $serializer->serializeInteger(self::$SCHEMA_WEIGHT, $this->weight, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->secondarySubnetId,
            1 => $this->secondaryInterfaceId,
            2 => $this->ipv4Address,
            3 => $this->ipv6Address,
            4 => $this->weight,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->secondarySubnetId,
            $this->secondaryInterfaceId,
            $this->ipv4Address,
            $this->ipv6Address,
            $this->weight
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
