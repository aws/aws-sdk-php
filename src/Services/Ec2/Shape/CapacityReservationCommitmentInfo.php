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
 * Information about your commitment for a future-dated Capacity Reservation.
 */
final class CapacityReservationCommitmentInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationCommitmentInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_COMMITTED_INSTANCE_COUNT;
    private static Schema $SCHEMA_COMMITMENT_END_DATE;
    private static Schema $SCHEMA_COMMITMENT_DURATION;

    /**
     * @param ?int $committedInstanceCount The instance capacity that you committed to when you requested the future-dated
     *        Capacity Reservation.
     * @param ?float $commitmentEndDate The date and time at which the commitment duration expires, in the ISO8601 format in
     *        the UTC time zone (YYYY-MM-DDThh:mm:ss.sssZ). You can't decrease the instance count or cancel the Capacity
     *        Reservation before this date and time.
     * @param ?int $commitmentDuration The commitment duration, in seconds, for the future-dated Capacity Reservation. This
     *        is the minimum duration for which you commit to having the Capacity Reservation in the active state in your
     * account
     *        after it has been delivered.
     */
    public function __construct(
        public readonly ?int $committedInstanceCount = null,
        public readonly ?float $commitmentEndDate = null,
        public readonly ?int $commitmentDuration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationCommitmentInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_COMMITTED_INSTANCE_COUNT = $m[0];
        self::$SCHEMA_COMMITMENT_END_DATE = $m[1];
        self::$SCHEMA_COMMITMENT_DURATION = $m[2];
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
        if (isset($this->committedInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_COMMITTED_INSTANCE_COUNT, $this->committedInstanceCount, 0);
        }
        if (isset($this->commitmentEndDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_COMMITMENT_END_DATE, $this->commitmentEndDate, 1);
        }
        if (isset($this->commitmentDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_COMMITMENT_DURATION, $this->commitmentDuration, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->committedInstanceCount,
            1 => $this->commitmentEndDate,
            2 => $this->commitmentDuration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->committedInstanceCount,
            $this->commitmentEndDate,
            $this->commitmentDuration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
