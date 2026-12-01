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
 * Describes the traffic matching criteria for a transit gateway metering policy rule.
 */
final class TransitGatewayMeteringPolicyRule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayMeteringPolicyRule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_TYPE;
    private static Schema $SCHEMA_SOURCE_CIDR_BLOCK;
    private static Schema $SCHEMA_SOURCE_PORT_RANGE;
    private static Schema $SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_TYPE;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_DESTINATION_PORT_RANGE;
    private static Schema $SCHEMA_PROTOCOL;

    public readonly ?TransitGatewayAttachmentResourceType $sourceTransitGatewayAttachmentType;
    public readonly ?TransitGatewayAttachmentResourceType $destinationTransitGatewayAttachmentType;

    /**
     * @param ?string $sourceTransitGatewayAttachmentId The ID of the source transit gateway attachment.
     * @param ?TransitGatewayAttachmentResourceType $sourceTransitGatewayAttachmentType The type of the source transit
     *        gateway attachment. Note that the tgw-peering resource type has been deprecated. To configure metering
     * policies for
     *        Connect, use the transport attachment type.
     * @param ?string $sourceCidrBlock The source CIDR block for the rule.
     * @param ?string $sourcePortRange The source port range for the rule.
     * @param ?string $destinationTransitGatewayAttachmentId The ID of the destination transit gateway attachment.
     * @param ?TransitGatewayAttachmentResourceType $destinationTransitGatewayAttachmentType The type of the destination
     *        transit gateway attachment. Note that the tgw-peering resource type has been deprecated. To configure metering
     *        policies for Connect, use the transport attachment type.
     * @param ?string $destinationCidrBlock The destination CIDR block for the rule.
     * @param ?string $destinationPortRange The destination port range for the rule.
     * @param ?string $protocol The protocol for the rule (1, 6, 17, etc.).
     */
    public function __construct(
        public readonly ?string $sourceTransitGatewayAttachmentId = null,
        TransitGatewayAttachmentResourceType|string|null $sourceTransitGatewayAttachmentType = null,
        public readonly ?string $sourceCidrBlock = null,
        public readonly ?string $sourcePortRange = null,
        public readonly ?string $destinationTransitGatewayAttachmentId = null,
        TransitGatewayAttachmentResourceType|string|null $destinationTransitGatewayAttachmentType = null,
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $destinationPortRange = null,
        public readonly ?string $protocol = null
    ) {
        $this->sourceTransitGatewayAttachmentType = $sourceTransitGatewayAttachmentType === null || $sourceTransitGatewayAttachmentType instanceof TransitGatewayAttachmentResourceType ? $sourceTransitGatewayAttachmentType : TransitGatewayAttachmentResourceType::fromValue($sourceTransitGatewayAttachmentType);
        $this->destinationTransitGatewayAttachmentType = $destinationTransitGatewayAttachmentType === null || $destinationTransitGatewayAttachmentType instanceof TransitGatewayAttachmentResourceType ? $destinationTransitGatewayAttachmentType : TransitGatewayAttachmentResourceType::fromValue($destinationTransitGatewayAttachmentType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayMeteringPolicyRule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_TYPE = $m[1];
        self::$SCHEMA_SOURCE_CIDR_BLOCK = $m[2];
        self::$SCHEMA_SOURCE_PORT_RANGE = $m[3];
        self::$SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[4];
        self::$SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_TYPE = $m[5];
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[6];
        self::$SCHEMA_DESTINATION_PORT_RANGE = $m[7];
        self::$SCHEMA_PROTOCOL = $m[8];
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
        if (isset($this->sourceTransitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->sourceTransitGatewayAttachmentId, 0);
        }
        if (isset($this->sourceTransitGatewayAttachmentType)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_TRANSIT_GATEWAY_ATTACHMENT_TYPE, $this->sourceTransitGatewayAttachmentType->value, 1);
        }
        if (isset($this->sourceCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_CIDR_BLOCK, $this->sourceCidrBlock, 2);
        }
        if (isset($this->sourcePortRange)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_PORT_RANGE, $this->sourcePortRange, 3);
        }
        if (isset($this->destinationTransitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->destinationTransitGatewayAttachmentId, 4);
        }
        if (isset($this->destinationTransitGatewayAttachmentType)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_TRANSIT_GATEWAY_ATTACHMENT_TYPE, $this->destinationTransitGatewayAttachmentType->value, 5);
        }
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 6);
        }
        if (isset($this->destinationPortRange)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_PORT_RANGE, $this->destinationPortRange, 7);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceTransitGatewayAttachmentId,
            1 => $this->sourceTransitGatewayAttachmentType,
            2 => $this->sourceCidrBlock,
            3 => $this->sourcePortRange,
            4 => $this->destinationTransitGatewayAttachmentId,
            5 => $this->destinationTransitGatewayAttachmentType,
            6 => $this->destinationCidrBlock,
            7 => $this->destinationPortRange,
            8 => $this->protocol,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceTransitGatewayAttachmentId,
            $this->sourceTransitGatewayAttachmentType,
            $this->sourceCidrBlock,
            $this->sourcePortRange,
            $this->destinationTransitGatewayAttachmentId,
            $this->destinationTransitGatewayAttachmentType,
            $this->destinationCidrBlock,
            $this->destinationPortRange,
            $this->protocol
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
