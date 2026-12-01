<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\OperatorRequest;
use Aws\Services\Ec2\Shape\PlacementStrategy;
use Aws\Services\Ec2\Shape\SpreadLevel;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreatePlacementGroupRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreatePlacementGroupRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PARTITION_COUNT;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_SPREAD_LEVEL;
    private static Schema $SCHEMA_LINKED_GROUP_ID;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_PARENT_GROUP_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_STRATEGY;

    public readonly ?SpreadLevel $spreadLevel;
    public readonly ?PlacementStrategy $strategy;

    /**
     * @param ?int $partitionCount The number of partitions. Valid only when Strategy is set to partition.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?SpreadLevel $spreadLevel Determines how placement groups spread instances. Host – You can use host only
     *        with Outpost placement groups. Rack – No usage restrictions.
     * @param ?string $linkedGroupId Reserved for future use.
     * @param ?OperatorRequest $operator Reserved for internal use.
     * @param ?string $parentGroupId The ID of a parent placement group. Valid only when Strategy is set to cluster.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $groupName A name for the placement group. Must be unique within the scope of your account for the
     *        Region. Constraints: Up to 255 ASCII characters
     * @param ?PlacementStrategy $strategy The placement strategy.
     */
    public function __construct(
        public readonly ?int $partitionCount = null,
        public readonly ?array $tagSpecifications = null,
        SpreadLevel|string|null $spreadLevel = null,
        public readonly ?string $linkedGroupId = null,
        public readonly ?OperatorRequest $operator = null,
        public readonly ?string $parentGroupId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $groupName = null,
        PlacementStrategy|string|null $strategy = null
    ) {
        $this->spreadLevel = $spreadLevel === null || $spreadLevel instanceof SpreadLevel ? $spreadLevel : SpreadLevel::fromValue($spreadLevel);
        $this->strategy = $strategy === null || $strategy instanceof PlacementStrategy ? $strategy : PlacementStrategy::fromValue($strategy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createPlacementGroupRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PARTITION_COUNT = $m[0];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[1];
        self::$SCHEMA_SPREAD_LEVEL = $m[2];
        self::$SCHEMA_LINKED_GROUP_ID = $m[3];
        self::$SCHEMA_OPERATOR = $m[4];
        self::$SCHEMA_PARENT_GROUP_ID = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
        self::$SCHEMA_GROUP_NAME = $m[7];
        self::$SCHEMA_STRATEGY = $m[8];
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
        if (isset($this->partitionCount)) {
            $serializer->serializeInteger(self::$SCHEMA_PARTITION_COUNT, $this->partitionCount, 0);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 1);
        }
        if (isset($this->spreadLevel)) {
            $serializer->serializeString(self::$SCHEMA_SPREAD_LEVEL, $this->spreadLevel->value, 2);
        }
        if (isset($this->linkedGroupId)) {
            $serializer->serializeString(self::$SCHEMA_LINKED_GROUP_ID, $this->linkedGroupId, 3);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 4);
        }
        if (isset($this->parentGroupId)) {
            $serializer->serializeString(self::$SCHEMA_PARENT_GROUP_ID, $this->parentGroupId, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 7);
        }
        if (isset($this->strategy)) {
            $serializer->serializeString(self::$SCHEMA_STRATEGY, $this->strategy->value, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->partitionCount,
            1 => $this->tagSpecifications,
            2 => $this->spreadLevel,
            3 => $this->linkedGroupId,
            4 => $this->operator,
            5 => $this->parentGroupId,
            6 => $this->dryRun,
            7 => $this->groupName,
            8 => $this->strategy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->partitionCount,
            $this->tagSpecifications,
            $this->spreadLevel,
            $this->linkedGroupId,
            $this->operator,
            $this->parentGroupId,
            $this->dryRun,
            $this->groupName,
            $this->strategy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
