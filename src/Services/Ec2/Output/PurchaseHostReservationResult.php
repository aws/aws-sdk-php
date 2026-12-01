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
final class PurchaseHostReservationResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PurchaseHostReservationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_PURCHASE;
    private static Schema $SCHEMA_TOTAL_HOURLY_PRICE;
    private static Schema $SCHEMA_TOTAL_UPFRONT_PRICE;

    public readonly ?CurrencyCodeValues $currencyCode;

    /**
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring Idempotency.
     * @param ?CurrencyCodeValues $currencyCode The currency in which the totalUpfrontPrice and totalHourlyPrice amounts are
     *        specified. At this time, the only supported currency is USD.
     * @param list<\Aws\Services\Ec2\Shape\Purchase>|null $purchase
     * @param ?string $totalHourlyPrice The total hourly price of the reservation calculated per hour.
     * @param ?string $totalUpfrontPrice The total amount charged to your account when you purchase the reservation.
     */
    public function __construct(
        public readonly ?string $clientToken = null,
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
        $s = Schemas::purchaseHostReservationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_TOKEN = $m[0];
        self::$SCHEMA_CURRENCY_CODE = $m[1];
        self::$SCHEMA_PURCHASE = $m[2];
        self::$SCHEMA_TOTAL_HOURLY_PRICE = $m[3];
        self::$SCHEMA_TOTAL_UPFRONT_PRICE = $m[4];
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
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 0);
        }
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode->value, 1);
        }
        if (isset($this->purchase)) {
            $serializer->serializeList(self::$SCHEMA_PURCHASE, $this->purchase, 2);
        }
        if (isset($this->totalHourlyPrice)) {
            $serializer->serializeString(self::$SCHEMA_TOTAL_HOURLY_PRICE, $this->totalHourlyPrice, 3);
        }
        if (isset($this->totalUpfrontPrice)) {
            $serializer->serializeString(self::$SCHEMA_TOTAL_UPFRONT_PRICE, $this->totalUpfrontPrice, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientToken,
            1 => $this->currencyCode,
            2 => $this->purchase,
            3 => $this->totalHourlyPrice,
            4 => $this->totalUpfrontPrice,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientToken,
            $this->currencyCode,
            $this->purchase,
            $this->totalHourlyPrice,
            $this->totalUpfrontPrice
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
