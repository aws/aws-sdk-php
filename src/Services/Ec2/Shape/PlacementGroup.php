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
 * Describes a placement group.
 */
final class PlacementGroup implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PlacementGroup';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STRATEGY;
    private static Schema $SCHEMA_PARTITION_COUNT;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_GROUP_ARN;
    private static Schema $SCHEMA_SPREAD_LEVEL;
    private static Schema $SCHEMA_LINKED_GROUP_ID;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_PARENT_GROUP_ID;

    public readonly ?PlacementGroupState $state;
    public readonly ?PlacementStrategy $strategy;
    public readonly ?SpreadLevel $spreadLevel;

    /**
     * @param ?string $groupName The name of the placement group.
     * @param ?PlacementGroupState $state The state of the placement group.
     * @param ?PlacementStrategy $strategy The placement strategy.
     * @param ?int $partitionCount The number of partitions. Valid only if strategy is set to partition.
     * @param ?string $groupId The ID of the placement group.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $groupArn The Amazon Resource Name (ARN) of the placement group.
     * @param ?SpreadLevel $spreadLevel The spread level for the placement group. Only Outpost placement groups can be
     *        spread across hosts.
     * @param ?string $linkedGroupId Reserved for future use.
     * @param ?OperatorResponse $operator The service provider that manages the Placement Group.
     * @param ?string $parentGroupId The ID of the parent placement group.
     */
    public function __construct(
        public readonly ?string $groupName = null,
        PlacementGroupState|string|null $state = null,
        PlacementStrategy|string|null $strategy = null,
        public readonly ?int $partitionCount = null,
        public readonly ?string $groupId = null,
        public readonly ?array $tags = null,
        public readonly ?string $groupArn = null,
        SpreadLevel|string|null $spreadLevel = null,
        public readonly ?string $linkedGroupId = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?string $parentGroupId = null
    ) {
        $this->state = $state === null || $state instanceof PlacementGroupState ? $state : PlacementGroupState::fromValue($state);
        $this->strategy = $strategy === null || $strategy instanceof PlacementStrategy ? $strategy : PlacementStrategy::fromValue($strategy);
        $this->spreadLevel = $spreadLevel === null || $spreadLevel instanceof SpreadLevel ? $spreadLevel : SpreadLevel::fromValue($spreadLevel);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::placementGroup();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_NAME = $m[0];
        self::$SCHEMA_STATE = $m[1];
        self::$SCHEMA_STRATEGY = $m[2];
        self::$SCHEMA_PARTITION_COUNT = $m[3];
        self::$SCHEMA_GROUP_ID = $m[4];
        self::$SCHEMA_TAGS = $m[5];
        self::$SCHEMA_GROUP_ARN = $m[6];
        self::$SCHEMA_SPREAD_LEVEL = $m[7];
        self::$SCHEMA_LINKED_GROUP_ID = $m[8];
        self::$SCHEMA_OPERATOR = $m[9];
        self::$SCHEMA_PARENT_GROUP_ID = $m[10];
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
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 0);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 1);
        }
        if (isset($this->strategy)) {
            $serializer->serializeString(self::$SCHEMA_STRATEGY, $this->strategy->value, 2);
        }
        if (isset($this->partitionCount)) {
            $serializer->serializeInteger(self::$SCHEMA_PARTITION_COUNT, $this->partitionCount, 3);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
        if (isset($this->groupArn)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ARN, $this->groupArn, 6);
        }
        if (isset($this->spreadLevel)) {
            $serializer->serializeString(self::$SCHEMA_SPREAD_LEVEL, $this->spreadLevel->value, 7);
        }
        if (isset($this->linkedGroupId)) {
            $serializer->serializeString(self::$SCHEMA_LINKED_GROUP_ID, $this->linkedGroupId, 8);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 9);
        }
        if (isset($this->parentGroupId)) {
            $serializer->serializeString(self::$SCHEMA_PARENT_GROUP_ID, $this->parentGroupId, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupName,
            1 => $this->state,
            2 => $this->strategy,
            3 => $this->partitionCount,
            4 => $this->groupId,
            5 => $this->tags,
            6 => $this->groupArn,
            7 => $this->spreadLevel,
            8 => $this->linkedGroupId,
            9 => $this->operator,
            10 => $this->parentGroupId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupName,
            $this->state,
            $this->strategy,
            $this->partitionCount,
            $this->groupId,
            $this->tags,
            $this->groupArn,
            $this->spreadLevel,
            $this->linkedGroupId,
            $this->operator,
            $this->parentGroupId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
