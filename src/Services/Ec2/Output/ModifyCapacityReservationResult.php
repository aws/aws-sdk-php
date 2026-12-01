<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityReservationAdjustmentDetails;
use Aws\Services\Ec2\Shape\CapacityReservationAdjustmentStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ModifyCapacityReservationResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyCapacityReservationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RETURN;
    private static Schema $SCHEMA_ADJUSTMENT_STATUS;
    private static Schema $SCHEMA_ADJUSTMENT_DETAILS;

    public readonly ?CapacityReservationAdjustmentStatus $adjustmentStatus;

    /**
     * @param ?bool $return Returns true if the request succeeds; otherwise, it returns an error.
     * @param ?CapacityReservationAdjustmentStatus $adjustmentStatus The status of the requested modification. For a
     *        description of each possible value, see the adjustmentStatus field of the CapacityReservation data type.
     * @param ?CapacityReservationAdjustmentDetails $adjustmentDetails The configuration that the Capacity Reservation will
     *        have after the adjustment is applied.
     */
    public function __construct(
        public readonly ?bool $return = null,
        CapacityReservationAdjustmentStatus|string|null $adjustmentStatus = null,
        public readonly ?CapacityReservationAdjustmentDetails $adjustmentDetails = null
    ) {
        $this->adjustmentStatus = $adjustmentStatus === null || $adjustmentStatus instanceof CapacityReservationAdjustmentStatus ? $adjustmentStatus : CapacityReservationAdjustmentStatus::fromValue($adjustmentStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyCapacityReservationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RETURN = $m[0];
        self::$SCHEMA_ADJUSTMENT_STATUS = $m[1];
        self::$SCHEMA_ADJUSTMENT_DETAILS = $m[2];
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
        if (isset($this->return)) {
            $serializer->serializeBoolean(self::$SCHEMA_RETURN, $this->return, 0);
        }
        if (isset($this->adjustmentStatus)) {
            $serializer->serializeString(self::$SCHEMA_ADJUSTMENT_STATUS, $this->adjustmentStatus->value, 1);
        }
        if (isset($this->adjustmentDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_ADJUSTMENT_DETAILS, $this->adjustmentDetails, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->return,
            1 => $this->adjustmentStatus,
            2 => $this->adjustmentDetails,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->return,
            $this->adjustmentStatus,
            $this->adjustmentDetails
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
