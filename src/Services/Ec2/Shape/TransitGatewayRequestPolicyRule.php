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
 * The matching criteria for a transit gateway policy table entry.
 */
final class TransitGatewayRequestPolicyRule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayRequestPolicyRule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_CIDR_BLOCK;
    private static Schema $SCHEMA_SOURCE_PORT_RANGE;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_DESTINATION_PORT_RANGE;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_META_DATA;

    /**
     * @param ?string $sourceCidrBlock The source CIDR block for the policy rule.
     * @param ?string $sourcePortRange The source port or port range for the policy rule. You can specify a port range only
     *        when Protocol is 6 (TCP) or 17 (UDP); for all other protocols, this value must be *.
     * @param ?string $destinationCidrBlock The destination CIDR block for the policy rule.
     * @param ?string $destinationPortRange The destination port or port range for the policy rule. You can specify a port
     *        range only when Protocol is 6 (TCP) or 17 (UDP); for all other protocols, this value must be *.
     * @param ?string $protocol The protocol for the policy rule. Valid values are 1 (ICMP), 6 (TCP), 17 (UDP), 47 (GRE), or
     *        * for all protocols.
     * @param ?TransitGatewayRequestPolicyRuleMetaData $metaData The metadata key-value pair for the policy rule.
     */
    public function __construct(
        public readonly ?string $sourceCidrBlock = null,
        public readonly ?string $sourcePortRange = null,
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $destinationPortRange = null,
        public readonly ?string $protocol = null,
        public readonly ?TransitGatewayRequestPolicyRuleMetaData $metaData = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayRequestPolicyRule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_CIDR_BLOCK = $m[0];
        self::$SCHEMA_SOURCE_PORT_RANGE = $m[1];
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[2];
        self::$SCHEMA_DESTINATION_PORT_RANGE = $m[3];
        self::$SCHEMA_PROTOCOL = $m[4];
        self::$SCHEMA_META_DATA = $m[5];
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
        if (isset($this->sourceCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_CIDR_BLOCK, $this->sourceCidrBlock, 0);
        }
        if (isset($this->sourcePortRange)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_PORT_RANGE, $this->sourcePortRange, 1);
        }
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 2);
        }
        if (isset($this->destinationPortRange)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_PORT_RANGE, $this->destinationPortRange, 3);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 4);
        }
        if (isset($this->metaData)) {
            $serializer->serializeStruct(self::$SCHEMA_META_DATA, $this->metaData, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceCidrBlock,
            1 => $this->sourcePortRange,
            2 => $this->destinationCidrBlock,
            3 => $this->destinationPortRange,
            4 => $this->protocol,
            5 => $this->metaData,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceCidrBlock,
            $this->sourcePortRange,
            $this->destinationCidrBlock,
            $this->destinationPortRange,
            $this->protocol,
            $this->metaData
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
