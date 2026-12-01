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
 * Describes the time period for a Scheduled Instance to start its first schedule. The time period must span less than
 * one day.
 */
final class SlotDateTimeRangeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SlotDateTimeRangeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EARLIEST_TIME;
    private static Schema $SCHEMA_LATEST_TIME;

    /**
     * @param ?float $earliestTime The earliest date and time, in UTC, for the Scheduled Instance to start.
     * @param ?float $latestTime The latest date and time, in UTC, for the Scheduled Instance to start. This value must be
     *        later than or equal to the earliest date and at most three months in the future.
     */
    public function __construct(
        public readonly ?float $earliestTime = null,
        public readonly ?float $latestTime = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::slotDateTimeRangeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EARLIEST_TIME = $m[0];
        self::$SCHEMA_LATEST_TIME = $m[1];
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
        if (isset($this->earliestTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EARLIEST_TIME, $this->earliestTime, 0);
        }
        if (isset($this->latestTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LATEST_TIME, $this->latestTime, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->earliestTime,
            1 => $this->latestTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->earliestTime,
            $this->latestTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
