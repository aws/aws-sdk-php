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
 * The BGP configuration information.
 */
final class TransitGatewayAttachmentBgpConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayAttachmentBgpConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ASN;
    private static Schema $SCHEMA_PEER_ASN;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ADDRESS;
    private static Schema $SCHEMA_PEER_ADDRESS;
    private static Schema $SCHEMA_BGP_STATUS;

    public readonly ?BgpStatus $bgpStatus;

    /**
     * @param ?int $transitGatewayAsn The transit gateway Autonomous System Number (ASN).
     * @param ?int $peerAsn The peer Autonomous System Number (ASN).
     * @param ?string $transitGatewayAddress The interior BGP peer IP address for the transit gateway.
     * @param ?string $peerAddress The interior BGP peer IP address for the appliance.
     * @param ?BgpStatus $bgpStatus The BGP status.
     */
    public function __construct(
        public readonly ?int $transitGatewayAsn = null,
        public readonly ?int $peerAsn = null,
        public readonly ?string $transitGatewayAddress = null,
        public readonly ?string $peerAddress = null,
        BgpStatus|string|null $bgpStatus = null
    ) {
        $this->bgpStatus = $bgpStatus === null || $bgpStatus instanceof BgpStatus ? $bgpStatus : BgpStatus::fromValue($bgpStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayAttachmentBgpConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ASN = $m[0];
        self::$SCHEMA_PEER_ASN = $m[1];
        self::$SCHEMA_TRANSIT_GATEWAY_ADDRESS = $m[2];
        self::$SCHEMA_PEER_ADDRESS = $m[3];
        self::$SCHEMA_BGP_STATUS = $m[4];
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
        if (isset($this->transitGatewayAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_TRANSIT_GATEWAY_ASN, $this->transitGatewayAsn, 0);
        }
        if (isset($this->peerAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_PEER_ASN, $this->peerAsn, 1);
        }
        if (isset($this->transitGatewayAddress)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ADDRESS, $this->transitGatewayAddress, 2);
        }
        if (isset($this->peerAddress)) {
            $serializer->serializeString(self::$SCHEMA_PEER_ADDRESS, $this->peerAddress, 3);
        }
        if (isset($this->bgpStatus)) {
            $serializer->serializeString(self::$SCHEMA_BGP_STATUS, $this->bgpStatus->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAsn,
            1 => $this->peerAsn,
            2 => $this->transitGatewayAddress,
            3 => $this->peerAddress,
            4 => $this->bgpStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayAsn,
            $this->peerAsn,
            $this->transitGatewayAddress,
            $this->peerAddress,
            $this->bgpStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
