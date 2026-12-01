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
 * Describes the changes that a Capacity Reservation modification quote will apply to a Capacity Reservation.
 */
final class ModificationReservationUpdate implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModificationReservationUpdate';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEW_COMMITMENT_END_DATE;
    private static Schema $SCHEMA_NEW_START_DATE;
    private static Schema $SCHEMA_NEW_COMMITMENT_DURATION;

    /**
     * @param ?float $newCommitmentEndDate The date and time at which the commitment duration will expire after the
     *        modification, in the ISO8601 format in the UTC time zone (YYYY-MM-DDThh:mm:ss.sssZ).
     * @param ?float $newStartDate The start date that the Capacity Reservation will have after the modification, in the
     *        ISO8601 format in the UTC time zone (YYYY-MM-DDThh:mm:ss.sssZ).
     * @param ?int $newCommitmentDuration The commitment duration, in seconds, that the Capacity Reservation will have after
     *        the modification.
     */
    public function __construct(
        public readonly ?float $newCommitmentEndDate = null,
        public readonly ?float $newStartDate = null,
        public readonly ?int $newCommitmentDuration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modificationReservationUpdate();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEW_COMMITMENT_END_DATE = $m[0];
        self::$SCHEMA_NEW_START_DATE = $m[1];
        self::$SCHEMA_NEW_COMMITMENT_DURATION = $m[2];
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
        if (isset($this->newCommitmentEndDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NEW_COMMITMENT_END_DATE, $this->newCommitmentEndDate, 0);
        }
        if (isset($this->newStartDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NEW_START_DATE, $this->newStartDate, 1);
        }
        if (isset($this->newCommitmentDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_NEW_COMMITMENT_DURATION, $this->newCommitmentDuration, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->newCommitmentEndDate,
            1 => $this->newStartDate,
            2 => $this->newCommitmentDuration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->newCommitmentEndDate,
            $this->newStartDate,
            $this->newCommitmentDuration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
