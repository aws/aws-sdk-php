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
 * Indicates whether the network was healthy or degraded at a particular point. The value is aggregated from the
 * startDate to the endDate. Currently only five_minutes is supported.
 */
final class MetricPoint implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MetricPoint';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_VALUE;
    private static Schema $SCHEMA_STATUS;

    /**
     * @param ?float $startDate The start date for the metric point. The starting date for the metric point. The starting
     *        time must be formatted as yyyy-mm-ddThh:mm:ss. For example, 2022-06-10T12:00:00.000Z.
     * @param ?float $endDate The end date for the metric point. The ending time must be formatted as yyyy-mm-ddThh:mm:ss.
     *        For example, 2022-06-12T12:00:00.000Z.
     * @param ?string $status The status of the metric point.
     */
    public function __construct(
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        public readonly ?float $value = null,
        public readonly ?string $status = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::metricPoint();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_START_DATE = $m[0];
        self::$SCHEMA_END_DATE = $m[1];
        self::$SCHEMA_VALUE = $m[2];
        self::$SCHEMA_STATUS = $m[3];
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
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 0);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 1);
        }
        if (isset($this->value)) {
            $serializer->serializeFloat(self::$SCHEMA_VALUE, $this->value, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->startDate,
            1 => $this->endDate,
            2 => $this->value,
            3 => $this->status,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->startDate,
            $this->endDate,
            $this->value,
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
