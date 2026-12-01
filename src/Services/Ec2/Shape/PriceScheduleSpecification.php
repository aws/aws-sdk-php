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
final class PriceScheduleSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PriceScheduleSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TERM;
    private static Schema $SCHEMA_PRICE;
    private static Schema $SCHEMA_CURRENCY_CODE;

    public readonly ?CurrencyCodeValues $currencyCode;

    /**
     * @param ?int $term The number of months remaining in the reservation. For example, 2 is the second to the last month
     *        before the capacity reservation expires.
     * @param ?float $price The fixed price for the term.
     * @param ?CurrencyCodeValues $currencyCode The currency for transacting the Reserved Instance resale. At this time, the
     *        only supported currency is USD.
     */
    public function __construct(
        public readonly ?int $term = null,
        public readonly ?float $price = null,
        CurrencyCodeValues|string|null $currencyCode = null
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
        $s = Schemas::priceScheduleSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TERM = $m[0];
        self::$SCHEMA_PRICE = $m[1];
        self::$SCHEMA_CURRENCY_CODE = $m[2];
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
        if (isset($this->term)) {
            $serializer->serializeInteger(self::$SCHEMA_TERM, $this->term, 0);
        }
        if (isset($this->price)) {
            $serializer->serializeFloat(self::$SCHEMA_PRICE, $this->price, 1);
        }
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->term,
            1 => $this->price,
            2 => $this->currencyCode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->term,
            $this->price,
            $this->currencyCode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
