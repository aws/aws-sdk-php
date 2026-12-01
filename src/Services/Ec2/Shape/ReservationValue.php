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
 * The cost associated with the Reserved Instance.
 */
final class ReservationValue implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservationValue';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HOURLY_PRICE;
    private static Schema $SCHEMA_REMAINING_TOTAL_VALUE;
    private static Schema $SCHEMA_REMAINING_UPFRONT_VALUE;

    /**
     * @param ?string $hourlyPrice The hourly rate of the reservation.
     * @param ?string $remainingTotalValue The balance of the total value (the sum of remainingUpfrontValue + hourlyPrice *
     *        number of hours remaining).
     * @param ?string $remainingUpfrontValue The remaining upfront cost of the reservation.
     */
    public function __construct(
        public readonly ?string $hourlyPrice = null,
        public readonly ?string $remainingTotalValue = null,
        public readonly ?string $remainingUpfrontValue = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservationValue();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HOURLY_PRICE = $m[0];
        self::$SCHEMA_REMAINING_TOTAL_VALUE = $m[1];
        self::$SCHEMA_REMAINING_UPFRONT_VALUE = $m[2];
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
        if (isset($this->hourlyPrice)) {
            $serializer->serializeString(self::$SCHEMA_HOURLY_PRICE, $this->hourlyPrice, 0);
        }
        if (isset($this->remainingTotalValue)) {
            $serializer->serializeString(self::$SCHEMA_REMAINING_TOTAL_VALUE, $this->remainingTotalValue, 1);
        }
        if (isset($this->remainingUpfrontValue)) {
            $serializer->serializeString(self::$SCHEMA_REMAINING_UPFRONT_VALUE, $this->remainingUpfrontValue, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->hourlyPrice,
            1 => $this->remainingTotalValue,
            2 => $this->remainingUpfrontValue,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->hourlyPrice,
            $this->remainingTotalValue,
            $this->remainingUpfrontValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
