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
 * Describes the price for a Reserved Instance.
 */
final class PriceSchedule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PriceSchedule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACTIVE;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_PRICE;
    private static Schema $SCHEMA_TERM;

    public readonly ?CurrencyCodeValues $currencyCode;

    /**
     * @param ?bool $active The current price schedule, as determined by the term remaining for the Reserved Instance in the
     *        listing. A specific price schedule is always in effect, but only one price schedule can be active at any time.
     * Take,
     *        for example, a Reserved Instance listing that has five months remaining in its term. When you specify price
     * schedules
     *        for five months and two months, this means that schedule 1, covering the first three months of the remaining
     * term,
     *        will be active during months 5, 4, and 3. Then schedule 2, covering the last two months of the term, will be
     * active
     *        for months 2 and 1.
     * @param ?CurrencyCodeValues $currencyCode The currency for transacting the Reserved Instance resale. At this time, the
     *        only supported currency is USD.
     * @param ?float $price The fixed price for the term.
     * @param ?int $term The number of months remaining in the reservation. For example, 2 is the second to the last month
     *        before the capacity reservation expires.
     */
    public function __construct(
        public readonly ?bool $active = null,
        CurrencyCodeValues|string|null $currencyCode = null,
        public readonly ?float $price = null,
        public readonly ?int $term = null
    ) {
        $this->currencyCode = $currencyCode === null || $currencyCode instanceof CurrencyCodeValues ? $currencyCode : CurrencyCodeValues::fromValue($currencyCode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::priceSchedule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACTIVE = $m[0];
        self::$SCHEMA_CURRENCY_CODE = $m[1];
        self::$SCHEMA_PRICE = $m[2];
        self::$SCHEMA_TERM = $m[3];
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
        if (isset($this->active)) {
            $serializer->serializeBoolean(self::$SCHEMA_ACTIVE, $this->active, 0);
        }
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode->value, 1);
        }
        if (isset($this->price)) {
            $serializer->serializeFloat(self::$SCHEMA_PRICE, $this->price, 2);
        }
        if (isset($this->term)) {
            $serializer->serializeInteger(self::$SCHEMA_TERM, $this->term, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->active,
            1 => $this->currencyCode,
            2 => $this->price,
            3 => $this->term,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->active,
            $this->currencyCode,
            $this->price,
            $this->term
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
