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
 * The total value of the new Convertible Reserved Instances.
 */
final class TargetReservationValue implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TargetReservationValue';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESERVATION_VALUE;
    private static Schema $SCHEMA_TARGET_CONFIGURATION;

    /**
     * @param ?ReservationValue $reservationValue The total value of the Convertible Reserved Instances that make up the
     *        exchange. This is the sum of the list value, remaining upfront price, and additional upfront cost of the
     * exchange.
     * @param ?TargetConfiguration $targetConfiguration The configuration of the Convertible Reserved Instances that make up
     *        the exchange.
     */
    public function __construct(
        public readonly ?ReservationValue $reservationValue = null,
        public readonly ?TargetConfiguration $targetConfiguration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::targetReservationValue();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESERVATION_VALUE = $m[0];
        self::$SCHEMA_TARGET_CONFIGURATION = $m[1];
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
        if (isset($this->targetConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_TARGET_CONFIGURATION, $this->targetConfiguration, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reservationValue,
            1 => $this->targetConfiguration,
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
            $this->targetConfiguration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
