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
 * Describes the limit price of a Reserved Instance offering.
 */
final class ReservedInstanceLimitPrice implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedInstanceLimitPrice';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AMOUNT;
    private static Schema $SCHEMA_CURRENCY_CODE;

    public readonly ?CurrencyCodeValues $currencyCode;

    /**
     * @param ?float $amount Used for Reserved Instance Marketplace offerings. Specifies the limit price on the total order
     *        (instanceCount * price).
     * @param ?CurrencyCodeValues $currencyCode The currency in which the limitPrice amount is specified. At this time, the
     *        only supported currency is USD.
     */
    public function __construct(
        public readonly ?float $amount = null,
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
        $s = Schemas::reservedInstanceLimitPrice();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AMOUNT = $m[0];
        self::$SCHEMA_CURRENCY_CODE = $m[1];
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
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->amount,
            1 => $this->currencyCode,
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
            $this->currencyCode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
