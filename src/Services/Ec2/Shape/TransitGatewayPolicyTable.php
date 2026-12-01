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
 * Describes a transit gateway policy table.
 */
final class TransitGatewayPolicyTable implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayPolicyTable';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayPolicyTableState $state;

    /**
     * @param ?string $transitGatewayPolicyTableId The ID of the transit gateway policy table.
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?TransitGatewayPolicyTableState $state The state of the transit gateway policy table
     * @param ?float $creationTime The timestamp when the transit gateway policy table was created.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayPolicyTableId = null,
        public readonly ?string $transitGatewayId = null,
        TransitGatewayPolicyTableState|string|null $state = null,
        public readonly ?float $creationTime = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayPolicyTableState ? $state : TransitGatewayPolicyTableState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayPolicyTable();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_CREATION_TIME = $m[3];
        self::$SCHEMA_TAGS = $m[4];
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
        if (isset($this->transitGatewayPolicyTableId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID, $this->transitGatewayPolicyTableId, 0);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayPolicyTableId,
            1 => $this->transitGatewayId,
            2 => $this->state,
            3 => $this->creationTime,
            4 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayPolicyTableId,
            $this->transitGatewayId,
            $this->state,
            $this->creationTime,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
