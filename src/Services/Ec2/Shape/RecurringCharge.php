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
 * Describes a recurring charge.
 */
final class RecurringCharge implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RecurringCharge';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AMOUNT;
    private static Schema $SCHEMA_FREQUENCY;

    public readonly ?RecurringChargeFrequency $frequency;

    /**
     * @param ?float $amount The amount of the recurring charge.
     * @param ?RecurringChargeFrequency $frequency The frequency of the recurring charge.
     */
    public function __construct(
        public readonly ?float $amount = null,
        RecurringChargeFrequency|string|null $frequency = null
    ) {
        $this->frequency = $frequency === null || $frequency instanceof RecurringChargeFrequency ? $frequency : RecurringChargeFrequency::fromValue($frequency);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::recurringCharge();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AMOUNT = $m[0];
        self::$SCHEMA_FREQUENCY = $m[1];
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
        if (isset($this->amount)) {
            $serializer->serializeFloat(self::$SCHEMA_AMOUNT, $this->amount, 0);
        }
        if (isset($this->frequency)) {
            $serializer->serializeString(self::$SCHEMA_FREQUENCY, $this->frequency->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->amount,
            1 => $this->frequency,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->amount,
            $this->frequency
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
