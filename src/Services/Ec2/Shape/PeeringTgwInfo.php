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
 * Information about the transit gateway in the peering attachment.
 */
final class PeeringTgwInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PeeringTgwInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_CORE_NETWORK_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_REGION;

    /**
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?string $coreNetworkId The ID of the core network where the transit gateway peer is located.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the transit gateway.
     * @param ?string $region The Region of the transit gateway.
     */
    public function __construct(
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $coreNetworkId = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $region = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::peeringTgwInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[0];
        self::$SCHEMA_CORE_NETWORK_ID = $m[1];
        self::$SCHEMA_OWNER_ID = $m[2];
        self::$SCHEMA_REGION = $m[3];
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
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 0);
        }
        if (isset($this->coreNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_CORE_NETWORK_ID, $this->coreNetworkId, 1);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 2);
        }
        if (isset($this->region)) {
            $serializer->serializeString(self::$SCHEMA_REGION, $this->region, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayId,
            1 => $this->coreNetworkId,
            2 => $this->ownerId,
            3 => $this->region,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayId,
            $this->coreNetworkId,
            $this->ownerId,
            $this->region
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
