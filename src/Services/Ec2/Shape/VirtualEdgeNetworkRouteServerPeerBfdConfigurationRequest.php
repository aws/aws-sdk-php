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
 * Describes the Bidirectional Forwarding Detection (BFD) configuration for a virtual edge network route server peer.
 */
final class VirtualEdgeNetworkRouteServerPeerBfdConfigurationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkRouteServerPeerBfdConfigurationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DURATION;
    private static Schema $SCHEMA_MULTIPLIER;

    /**
     * @param ?int $duration The minimum interval, in milliseconds, between BFD control packets. Valid values are from 100
     *        to 30000. The default is 100.
     * @param ?int $multiplier The number of consecutive BFD control packets that can be missed before the peer is
     *        considered unavailable. Valid values are from 3 to 10. The default is 3.
     */
    public function __construct(
        public readonly ?int $duration = null,
        public readonly ?int $multiplier = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkRouteServerPeerBfdConfigurationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DURATION = $m[0];
        self::$SCHEMA_MULTIPLIER = $m[1];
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
        if (isset($this->duration)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION, $this->duration, 0);
        }
        if (isset($this->multiplier)) {
            $serializer->serializeInteger(self::$SCHEMA_MULTIPLIER, $this->multiplier, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->duration,
            1 => $this->multiplier,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->duration,
            $this->multiplier
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
