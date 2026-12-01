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
 * Describes the Connect peer details.
 */
final class TransitGatewayConnectPeerConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayConnectPeerConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ADDRESS;
    private static Schema $SCHEMA_PEER_ADDRESS;
    private static Schema $SCHEMA_INSIDE_CIDR_BLOCKS;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_BGP_CONFIGURATIONS;

    public readonly ?ProtocolValue $protocol;

    /**
     * @param ?string $transitGatewayAddress The Connect peer IP address on the transit gateway side of the tunnel.
     * @param ?string $peerAddress The Connect peer IP address on the appliance side of the tunnel.
     * @param list<string>|null $insideCidrBlocks
     * @param ?ProtocolValue $protocol The tunnel protocol.
     * @param list<\Aws\Services\Ec2\Shape\TransitGatewayAttachmentBgpConfiguration>|null $bgpConfigurations
     */
    public function __construct(
        public readonly ?string $transitGatewayAddress = null,
        public readonly ?string $peerAddress = null,
        public readonly ?array $insideCidrBlocks = null,
        ProtocolValue|string|null $protocol = null,
        public readonly ?array $bgpConfigurations = null
    ) {
        $this->protocol = $protocol === null || $protocol instanceof ProtocolValue ? $protocol : ProtocolValue::fromValue($protocol);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayConnectPeerConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ADDRESS = $m[0];
        self::$SCHEMA_PEER_ADDRESS = $m[1];
        self::$SCHEMA_INSIDE_CIDR_BLOCKS = $m[2];
        self::$SCHEMA_PROTOCOL = $m[3];
        self::$SCHEMA_BGP_CONFIGURATIONS = $m[4];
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
        if (isset($this->transitGatewayAddress)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ADDRESS, $this->transitGatewayAddress, 0);
        }
        if (isset($this->peerAddress)) {
            $serializer->serializeString(self::$SCHEMA_PEER_ADDRESS, $this->peerAddress, 1);
        }
        if (isset($this->insideCidrBlocks)) {
            $serializer->serializeList(self::$SCHEMA_INSIDE_CIDR_BLOCKS, $this->insideCidrBlocks, 2);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol->value, 3);
        }
        if (isset($this->bgpConfigurations)) {
            $serializer->serializeList(self::$SCHEMA_BGP_CONFIGURATIONS, $this->bgpConfigurations, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAddress,
            1 => $this->peerAddress,
            2 => $this->insideCidrBlocks,
            3 => $this->protocol,
            4 => $this->bgpConfigurations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayAddress,
            $this->peerAddress,
            $this->insideCidrBlocks,
            $this->protocol,
            $this->bgpConfigurations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
