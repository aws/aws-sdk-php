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
 * Describes the result of the purchase.
 */
final class Purchase implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Purchase';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_DURATION;
    private static Schema $SCHEMA_HOST_ID_SET;
    private static Schema $SCHEMA_HOST_RESERVATION_ID;
    private static Schema $SCHEMA_HOURLY_PRICE;
    private static Schema $SCHEMA_INSTANCE_FAMILY;
    private static Schema $SCHEMA_PAYMENT_OPTION;
    private static Schema $SCHEMA_UPFRONT_PRICE;

    public readonly ?CurrencyCodeValues $currencyCode;
    public readonly ?PaymentOption $paymentOption;

    /**
     * @param ?CurrencyCodeValues $currencyCode The currency in which the UpfrontPrice and HourlyPrice amounts are
     *        specified. At this time, the only supported currency is USD.
     * @param ?int $duration The duration of the reservation's term in seconds.
     * @param list<string>|null $hostIdSet
     * @param ?string $hostReservationId The ID of the reservation.
     * @param ?string $hourlyPrice The hourly price of the reservation per hour.
     * @param ?string $instanceFamily The instance family on the Dedicated Host that the reservation can be associated with.
     * @param ?PaymentOption $paymentOption The payment option for the reservation.
     * @param ?string $upfrontPrice The upfront price of the reservation.
     */
    public function __construct(
        CurrencyCodeValues|string|null $currencyCode = null,
        public readonly ?int $duration = null,
        public readonly ?array $hostIdSet = null,
        public readonly ?string $hostReservationId = null,
        public readonly ?string $hourlyPrice = null,
        public readonly ?string $instanceFamily = null,
        PaymentOption|string|null $paymentOption = null,
        public readonly ?string $upfrontPrice = null
    ) {
        $this->currencyCode = $currencyCode === null || $currencyCode instanceof CurrencyCodeValues ? $currencyCode : CurrencyCodeValues::fromValue($currencyCode);
        $this->paymentOption = $paymentOption === null || $paymentOption instanceof PaymentOption ? $paymentOption : PaymentOption::fromValue($paymentOption);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::purchase();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENCY_CODE = $m[0];
        self::$SCHEMA_DURATION = $m[1];
        self::$SCHEMA_HOST_ID_SET = $m[2];
        self::$SCHEMA_HOST_RESERVATION_ID = $m[3];
        self::$SCHEMA_HOURLY_PRICE = $m[4];
        self::$SCHEMA_INSTANCE_FAMILY = $m[5];
        self::$SCHEMA_PAYMENT_OPTION = $m[6];
        self::$SCHEMA_UPFRONT_PRICE = $m[7];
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
        if (isset($this->duration)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION, $this->duration, 1);
        }
        if (isset($this->hostIdSet)) {
            $serializer->serializeList(self::$SCHEMA_HOST_ID_SET, $this->hostIdSet, 2);
        }
        if (isset($this->hostReservationId)) {
            $serializer->serializeString(self::$SCHEMA_HOST_RESERVATION_ID, $this->hostReservationId, 3);
        }
        if (isset($this->hourlyPrice)) {
            $serializer->serializeString(self::$SCHEMA_HOURLY_PRICE, $this->hourlyPrice, 4);
        }
        if (isset($this->instanceFamily)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_FAMILY, $this->instanceFamily, 5);
        }
        if (isset($this->paymentOption)) {
            $serializer->serializeString(self::$SCHEMA_PAYMENT_OPTION, $this->paymentOption->value, 6);
        }
        if (isset($this->upfrontPrice)) {
            $serializer->serializeString(self::$SCHEMA_UPFRONT_PRICE, $this->upfrontPrice, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->currencyCode,
            1 => $this->duration,
            2 => $this->hostIdSet,
            3 => $this->hostReservationId,
            4 => $this->hourlyPrice,
            5 => $this->instanceFamily,
            6 => $this->paymentOption,
            7 => $this->upfrontPrice,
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
            $this->duration,
            $this->hostIdSet,
            $this->hostReservationId,
            $this->hourlyPrice,
            $this->instanceFamily,
            $this->paymentOption,
            $this->upfrontPrice
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
