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
 * Describes a stateful rule.
 */
final class FirewallStatefulRule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FirewallStatefulRule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RULE_GROUP_ARN;
    private static Schema $SCHEMA_SOURCES;
    private static Schema $SCHEMA_DESTINATIONS;
    private static Schema $SCHEMA_SOURCE_PORTS;
    private static Schema $SCHEMA_DESTINATION_PORTS;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_RULE_ACTION;
    private static Schema $SCHEMA_DIRECTION;

    /**
     * @param ?string $ruleGroupArn The ARN of the stateful rule group.
     * @param list<string>|null $sources
     * @param list<string>|null $destinations
     * @param list<\Aws\Services\Ec2\Shape\PortRange>|null $sourcePorts
     * @param list<\Aws\Services\Ec2\Shape\PortRange>|null $destinationPorts
     * @param ?string $protocol The protocol.
     * @param ?string $ruleAction The rule action. The possible values are pass, drop, and alert.
     * @param ?string $direction The direction. The possible values are FORWARD and ANY.
     */
    public function __construct(
        public readonly ?string $ruleGroupArn = null,
        public readonly ?array $sources = null,
        public readonly ?array $destinations = null,
        public readonly ?array $sourcePorts = null,
        public readonly ?array $destinationPorts = null,
        public readonly ?string $protocol = null,
        public readonly ?string $ruleAction = null,
        public readonly ?string $direction = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::firewallStatefulRule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RULE_GROUP_ARN = $m[0];
        self::$SCHEMA_SOURCES = $m[1];
        self::$SCHEMA_DESTINATIONS = $m[2];
        self::$SCHEMA_SOURCE_PORTS = $m[3];
        self::$SCHEMA_DESTINATION_PORTS = $m[4];
        self::$SCHEMA_PROTOCOL = $m[5];
        self::$SCHEMA_RULE_ACTION = $m[6];
        self::$SCHEMA_DIRECTION = $m[7];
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
        if (isset($this->ruleGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_RULE_GROUP_ARN, $this->ruleGroupArn, 0);
        }
        if (isset($this->sources)) {
            $serializer->serializeList(self::$SCHEMA_SOURCES, $this->sources, 1);
        }
        if (isset($this->destinations)) {
            $serializer->serializeList(self::$SCHEMA_DESTINATIONS, $this->destinations, 2);
        }
        if (isset($this->sourcePorts)) {
            $serializer->serializeList(self::$SCHEMA_SOURCE_PORTS, $this->sourcePorts, 3);
        }
        if (isset($this->destinationPorts)) {
            $serializer->serializeList(self::$SCHEMA_DESTINATION_PORTS, $this->destinationPorts, 4);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 5);
        }
        if (isset($this->ruleAction)) {
            $serializer->serializeString(self::$SCHEMA_RULE_ACTION, $this->ruleAction, 6);
        }
        if (isset($this->direction)) {
            $serializer->serializeString(self::$SCHEMA_DIRECTION, $this->direction, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ruleGroupArn,
            1 => $this->sources,
            2 => $this->destinations,
            3 => $this->sourcePorts,
            4 => $this->destinationPorts,
            5 => $this->protocol,
            6 => $this->ruleAction,
            7 => $this->direction,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ruleGroupArn,
            $this->sources,
            $this->destinations,
            $this->sourcePorts,
            $this->destinationPorts,
            $this->protocol,
            $this->ruleAction,
            $this->direction
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
