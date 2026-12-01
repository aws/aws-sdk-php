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
 * Describes the deregistered transit gateway multicast group sources.
 */
final class TransitGatewayMulticastDeregisteredGroupSources implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayMulticastDeregisteredGroupSources';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ID;
    private static Schema $SCHEMA_DEREGISTERED_NETWORK_INTERFACE_IDS;
    private static Schema $SCHEMA_GROUP_IP_ADDRESS;

    /**
     * @param ?string $transitGatewayMulticastDomainId The ID of the transit gateway multicast domain.
     * @param list<string>|null $deregisteredNetworkInterfaceIds
     * @param ?string $groupIpAddress The IP address assigned to the transit gateway multicast group.
     */
    public function __construct(
        public readonly ?string $transitGatewayMulticastDomainId = null,
        public readonly ?array $deregisteredNetworkInterfaceIds = null,
        public readonly ?string $groupIpAddress = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayMulticastDeregisteredGroupSources();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ID = $m[0];
        self::$SCHEMA_DEREGISTERED_NETWORK_INTERFACE_IDS = $m[1];
        self::$SCHEMA_GROUP_IP_ADDRESS = $m[2];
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
        if (isset($this->transitGatewayMulticastDomainId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ID, $this->transitGatewayMulticastDomainId, 0);
        }
        if (isset($this->deregisteredNetworkInterfaceIds)) {
            $serializer->serializeList(self::$SCHEMA_DEREGISTERED_NETWORK_INTERFACE_IDS, $this->deregisteredNetworkInterfaceIds, 1);
        }
        if (isset($this->groupIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_IP_ADDRESS, $this->groupIpAddress, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayMulticastDomainId,
            1 => $this->deregisteredNetworkInterfaceIds,
            2 => $this->groupIpAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayMulticastDomainId,
            $this->deregisteredNetworkInterfaceIds,
            $this->groupIpAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
