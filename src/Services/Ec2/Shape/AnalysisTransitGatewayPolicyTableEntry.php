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
 * Describes an entry in a transit gateway policy table.
 */
final class AnalysisTransitGatewayPolicyTableEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AnalysisTransitGatewayPolicyTableEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RULE_NUMBER;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_SOURCE_CIDR;
    private static Schema $SCHEMA_DESTINATION_CIDR;
    private static Schema $SCHEMA_SOURCE_PORT_RANGE;
    private static Schema $SCHEMA_DESTINATION_PORT_RANGE;
    private static Schema $SCHEMA_TARGET_ROUTE_TABLE_ID;

    /**
     * @param ?int $ruleNumber The rule number for the policy table entry. Entries are evaluated in ascending order of rule
     *        number.
     * @param ?string $protocol The protocol number. A value of -1 means that the entry matches all protocols.
     * @param ?string $sourceCidr The source CIDR block. If this value is not present, the entry matches any source address.
     * @param ?string $destinationCidr The destination CIDR block. If this value is not present, the entry matches any
     *        destination address.
     * @param ?PortRange $sourcePortRange The source port range. If this value is not present, the entry matches any source
     *        port.
     * @param ?PortRange $destinationPortRange The destination port range. If this value is not present, the entry matches
     *        any destination port.
     * @param ?string $targetRouteTableId The ID of the transit gateway route table to which the entry routes matching
     *        traffic.
     */
    public function __construct(
        public readonly ?int $ruleNumber = null,
        public readonly ?string $protocol = null,
        public readonly ?string $sourceCidr = null,
        public readonly ?string $destinationCidr = null,
        public readonly ?PortRange $sourcePortRange = null,
        public readonly ?PortRange $destinationPortRange = null,
        public readonly ?string $targetRouteTableId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::analysisTransitGatewayPolicyTableEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RULE_NUMBER = $m[0];
        self::$SCHEMA_PROTOCOL = $m[1];
        self::$SCHEMA_SOURCE_CIDR = $m[2];
        self::$SCHEMA_DESTINATION_CIDR = $m[3];
        self::$SCHEMA_SOURCE_PORT_RANGE = $m[4];
        self::$SCHEMA_DESTINATION_PORT_RANGE = $m[5];
        self::$SCHEMA_TARGET_ROUTE_TABLE_ID = $m[6];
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
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 0);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 1);
        }
        if (isset($this->sourceCidr)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_CIDR, $this->sourceCidr, 2);
        }
        if (isset($this->destinationCidr)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR, $this->destinationCidr, 3);
        }
        if (isset($this->sourcePortRange)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_PORT_RANGE, $this->sourcePortRange, 4);
        }
        if (isset($this->destinationPortRange)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_PORT_RANGE, $this->destinationPortRange, 5);
        }
        if (isset($this->targetRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ROUTE_TABLE_ID, $this->targetRouteTableId, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ruleNumber,
            1 => $this->protocol,
            2 => $this->sourceCidr,
            3 => $this->destinationCidr,
            4 => $this->sourcePortRange,
            5 => $this->destinationPortRange,
            6 => $this->targetRouteTableId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ruleNumber,
            $this->protocol,
            $this->sourceCidr,
            $this->destinationCidr,
            $this->sourcePortRange,
            $this->destinationPortRange,
            $this->targetRouteTableId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
