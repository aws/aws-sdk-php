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
 * Describes a static route for a VPN connection.
 */
final class VpnStaticRoute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpnStaticRoute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_SOURCE;
    private static Schema $SCHEMA_STATE;

    public readonly ?VpnStaticRouteSource $source;
    public readonly ?VpnState $state;

    /**
     * @param ?string $destinationCidrBlock The CIDR block associated with the local subnet of the customer data center.
     * @param ?VpnStaticRouteSource $source Indicates how the routes were provided.
     * @param ?VpnState $state The current state of the static route.
     */
    public function __construct(
        public readonly ?string $destinationCidrBlock = null,
        VpnStaticRouteSource|string|null $source = null,
        VpnState|string|null $state = null
    ) {
        $this->source = $source === null || $source instanceof VpnStaticRouteSource ? $source : VpnStaticRouteSource::fromValue($source);
        $this->state = $state === null || $state instanceof VpnState ? $state : VpnState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpnStaticRoute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[0];
        self::$SCHEMA_SOURCE = $m[1];
        self::$SCHEMA_STATE = $m[2];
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
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 0);
        }
        if (isset($this->source)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE, $this->source->value, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destinationCidrBlock,
            1 => $this->source,
            2 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->destinationCidrBlock,
            $this->source,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
