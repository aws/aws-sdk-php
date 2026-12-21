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
 * Describes a route filter for a virtual edge network gateway route table association.
 */
final class VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilterRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilterRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAX_PREFIX_LENGTH;

    /**
     * @param ?int $maxPrefixLength The maximum prefix length of routes that route server peers can advertise. Routes that
     *        are more specific are filtered out of the forwarding information base (FIB). For IPv4 route tables, the value
     * must be
     *        between 12 and 28. For IPv6 route tables, the value must be between 44 and 64. If you don't specify a value,
     * no
     *        maximum prefix length applies.
     */
    public function __construct(
        public readonly ?int $maxPrefixLength = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkGatewayRouteTableAssociationRouteFilterRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAX_PREFIX_LENGTH = $m[0];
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
        if (isset($this->maxPrefixLength)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_PREFIX_LENGTH, $this->maxPrefixLength, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->maxPrefixLength,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->maxPrefixLength
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
