<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DescribeAggregateIdFormatResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeAggregateIdFormatResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USE_LONG_IDS_AGGREGATED;
    private static Schema $SCHEMA_STATUSES;

    /**
     * @param ?bool $useLongIdsAggregated Indicates whether all resource types in the Region are configured to use longer
     *        IDs. This value is only true if all users are configured to use longer IDs for all resources types in the
     * Region.
     * @param list<\Aws\Services\Ec2\Shape\IdFormat>|null $statuses
     */
    public function __construct(
        public readonly ?bool $useLongIdsAggregated = null,
        public readonly ?array $statuses = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeAggregateIdFormatResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USE_LONG_IDS_AGGREGATED = $m[0];
        self::$SCHEMA_STATUSES = $m[1];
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
        if (isset($this->useLongIdsAggregated)) {
            $serializer->serializeBoolean(self::$SCHEMA_USE_LONG_IDS_AGGREGATED, $this->useLongIdsAggregated, 0);
        }
        if (isset($this->statuses)) {
            $serializer->serializeList(self::$SCHEMA_STATUSES, $this->statuses, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->useLongIdsAggregated,
            1 => $this->statuses,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->useLongIdsAggregated,
            $this->statuses
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
