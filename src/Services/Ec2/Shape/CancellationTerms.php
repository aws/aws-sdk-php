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
 * Describes the cancellation terms for cancelling a future-dated Capacity Reservation during its commitment duration.
 */
final class CancellationTerms implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CancellationTerms';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CANCELLATION_TYPE;
    private static Schema $SCHEMA_RESERVATION_STATE;
    private static Schema $SCHEMA_COMMITTED_INSTANCE_COUNT;
    private static Schema $SCHEMA_CHARGE_COMMITMENT_DURATION_HOURS;
    private static Schema $SCHEMA_CHARGE_END_DATE;

    public readonly ?ApplyCancellationCharges $cancellationType;

    /**
     * @param ?ApplyCancellationCharges $cancellationType The type of cancellation charge. Possible values include
     *        commitment-wind-down.
     * @param ?string $reservationState The state that the Capacity Reservation will transition to after cancellation.
     * @param ?int $committedInstanceCount The number of instances under commitment after cancellation.
     * @param ?int $chargeCommitmentDurationHours The number of hours for which cancellation charges will apply.
     * @param ?float $chargeEndDate The date and time at which cancellation charges will stop.
     */
    public function __construct(
        ApplyCancellationCharges|string|null $cancellationType = null,
        public readonly ?string $reservationState = null,
        public readonly ?int $committedInstanceCount = null,
        public readonly ?int $chargeCommitmentDurationHours = null,
        public readonly ?float $chargeEndDate = null
    ) {
        $this->cancellationType = $cancellationType === null || $cancellationType instanceof ApplyCancellationCharges ? $cancellationType : ApplyCancellationCharges::fromValue($cancellationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::cancellationTerms();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CANCELLATION_TYPE = $m[0];
        self::$SCHEMA_RESERVATION_STATE = $m[1];
        self::$SCHEMA_COMMITTED_INSTANCE_COUNT = $m[2];
        self::$SCHEMA_CHARGE_COMMITMENT_DURATION_HOURS = $m[3];
        self::$SCHEMA_CHARGE_END_DATE = $m[4];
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
        if (isset($this->cancellationType)) {
            $serializer->serializeString(self::$SCHEMA_CANCELLATION_TYPE, $this->cancellationType->value, 0);
        }
        if (isset($this->reservationState)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_STATE, $this->reservationState, 1);
        }
        if (isset($this->committedInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_COMMITTED_INSTANCE_COUNT, $this->committedInstanceCount, 2);
        }
        if (isset($this->chargeCommitmentDurationHours)) {
            $serializer->serializeInteger(self::$SCHEMA_CHARGE_COMMITMENT_DURATION_HOURS, $this->chargeCommitmentDurationHours, 3);
        }
        if (isset($this->chargeEndDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CHARGE_END_DATE, $this->chargeEndDate, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cancellationType,
            1 => $this->reservationState,
            2 => $this->committedInstanceCount,
            3 => $this->chargeCommitmentDurationHours,
            4 => $this->chargeEndDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cancellationType,
            $this->reservationState,
            $this->committedInstanceCount,
            $this->chargeCommitmentDurationHours,
            $this->chargeEndDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
