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
 * Describes the Transit Gateway configuration for a Client VPN endpoint.
 */
final class TransitGatewayConfigurationDescribeEndpointStructure implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayConfigurationDescribeEndpointStructure';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_IDS;

    /**
     * @param ?string $transitGatewayId The ID of the Transit Gateway.
     * @param ?string $transitGatewayAttachmentId The ID of the Transit Gateway attachment.
     * @param list<string>|null $availabilityZones
     * @param list<string>|null $availabilityZoneIds
     */
    public function __construct(
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?array $availabilityZones = null,
        public readonly ?array $availabilityZoneIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayConfigurationDescribeEndpointStructure();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONES = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE_IDS = $m[3];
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
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 1);
        }
        if (isset($this->availabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONES, $this->availabilityZones, 2);
        }
        if (isset($this->availabilityZoneIds)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONE_IDS, $this->availabilityZoneIds, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayId,
            1 => $this->transitGatewayAttachmentId,
            2 => $this->availabilityZones,
            3 => $this->availabilityZoneIds,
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
            $this->transitGatewayAttachmentId,
            $this->availabilityZones,
            $this->availabilityZoneIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
