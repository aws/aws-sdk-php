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
 * The total value of the Convertible Reserved Instance.
 */
final class ReservedInstanceReservationValue implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedInstanceReservationValue';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESERVATION_VALUE;
    private static Schema $SCHEMA_RESERVED_INSTANCE_ID;

    /**
     * @param ?ReservationValue $reservationValue The total value of the Convertible Reserved Instance that you are
     *        exchanging.
     * @param ?string $reservedInstanceId The ID of the Convertible Reserved Instance that you are exchanging.
     */
    public function __construct(
        public readonly ?ReservationValue $reservationValue = null,
        public readonly ?string $reservedInstanceId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservedInstanceReservationValue();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESERVATION_VALUE = $m[0];
        self::$SCHEMA_RESERVED_INSTANCE_ID = $m[1];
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
        if (isset($this->reservationValue)) {
            $serializer->serializeStruct(self::$SCHEMA_RESERVATION_VALUE, $this->reservationValue, 0);
        }
        if (isset($this->reservedInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCE_ID, $this->reservedInstanceId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reservationValue,
            1 => $this->reservedInstanceId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reservationValue,
            $this->reservedInstanceId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
