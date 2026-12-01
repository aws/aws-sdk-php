<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CurrencyCodeValues;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetHostReservationPurchasePreviewResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetHostReservationPurchasePreviewResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_PURCHASE;
    private static Schema $SCHEMA_TOTAL_HOURLY_PRICE;
    private static Schema $SCHEMA_TOTAL_UPFRONT_PRICE;

    public readonly ?CurrencyCodeValues $currencyCode;

    /**
     * @param ?CurrencyCodeValues $currencyCode The currency in which the totalUpfrontPrice and totalHourlyPrice amounts are
     *        specified. At this time, the only supported currency is USD.
     * @param list<\Aws\Services\Ec2\Shape\Purchase>|null $purchase
     * @param ?string $totalHourlyPrice The potential total hourly price of the reservation per hour.
     * @param ?string $totalUpfrontPrice The potential total upfront price. This is billed immediately.
     */
    public function __construct(
        CurrencyCodeValues|string|null $currencyCode = null,
        public readonly ?array $purchase = null,
        public readonly ?string $totalHourlyPrice = null,
        public readonly ?string $totalUpfrontPrice = null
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
        $s = Schemas::getHostReservationPurchasePreviewResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENCY_CODE = $m[0];
        self::$SCHEMA_PURCHASE = $m[1];
        self::$SCHEMA_TOTAL_HOURLY_PRICE = $m[2];
        self::$SCHEMA_TOTAL_UPFRONT_PRICE = $m[3];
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
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode->value, 0);
        }
        if (isset($this->purchase)) {
            $serializer->serializeList(self::$SCHEMA_PURCHASE, $this->purchase, 1);
        }
        if (isset($this->totalHourlyPrice)) {
            $serializer->serializeString(self::$SCHEMA_TOTAL_HOURLY_PRICE, $this->totalHourlyPrice, 2);
        }
        if (isset($this->totalUpfrontPrice)) {
            $serializer->serializeString(self::$SCHEMA_TOTAL_UPFRONT_PRICE, $this->totalUpfrontPrice, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->currencyCode,
            1 => $this->purchase,
            2 => $this->totalHourlyPrice,
            3 => $this->totalUpfrontPrice,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->currencyCode,
            $this->purchase,
            $this->totalHourlyPrice,
            $this->totalUpfrontPrice
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
