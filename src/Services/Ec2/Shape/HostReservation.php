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
 * Details about the Dedicated Host Reservation and associated Dedicated Hosts.
 */
final class HostReservation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#HostReservation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_COUNT;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_DURATION;
    private static Schema $SCHEMA_END;
    private static Schema $SCHEMA_HOST_ID_SET;
    private static Schema $SCHEMA_HOST_RESERVATION_ID;
    private static Schema $SCHEMA_HOURLY_PRICE;
    private static Schema $SCHEMA_INSTANCE_FAMILY;
    private static Schema $SCHEMA_OFFERING_ID;
    private static Schema $SCHEMA_PAYMENT_OPTION;
    private static Schema $SCHEMA_START;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_UPFRONT_PRICE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?CurrencyCodeValues $currencyCode;
    public readonly ?PaymentOption $paymentOption;
    public readonly ?ReservationState $state;

    /**
     * @param ?int $count The number of Dedicated Hosts the reservation is associated with.
     * @param ?CurrencyCodeValues $currencyCode The currency in which the upfrontPrice and hourlyPrice amounts are
     *        specified. At this time, the only supported currency is USD.
     * @param ?int $duration The length of the reservation's term, specified in seconds. Can be 31536000 (1 year) | 94608000
     *        (3 years).
     * @param ?float $end The date and time that the reservation ends.
     * @param list<string>|null $hostIdSet
     * @param ?string $hostReservationId The ID of the reservation that specifies the associated Dedicated Hosts.
     * @param ?string $hourlyPrice The hourly price of the reservation.
     * @param ?string $instanceFamily The instance family of the Dedicated Host Reservation. The instance family on the
     *        Dedicated Host must be the same in order for it to benefit from the reservation.
     * @param ?string $offeringId The ID of the reservation. This remains the same regardless of which Dedicated Hosts are
     *        associated with it.
     * @param ?PaymentOption $paymentOption The payment option selected for this reservation.
     * @param ?float $start The date and time that the reservation started.
     * @param ?ReservationState $state The state of the reservation.
     * @param ?string $upfrontPrice The upfront price of the reservation.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?int $count = null,
        CurrencyCodeValues|string|null $currencyCode = null,
        public readonly ?int $duration = null,
        public readonly ?float $end = null,
        public readonly ?array $hostIdSet = null,
        public readonly ?string $hostReservationId = null,
        public readonly ?string $hourlyPrice = null,
        public readonly ?string $instanceFamily = null,
        public readonly ?string $offeringId = null,
        PaymentOption|string|null $paymentOption = null,
        public readonly ?float $start = null,
        ReservationState|string|null $state = null,
        public readonly ?string $upfrontPrice = null,
        public readonly ?array $tags = null
    ) {
        $this->currencyCode = $currencyCode === null || $currencyCode instanceof CurrencyCodeValues ? $currencyCode : CurrencyCodeValues::fromValue($currencyCode);
        $this->paymentOption = $paymentOption === null || $paymentOption instanceof PaymentOption ? $paymentOption : PaymentOption::fromValue($paymentOption);
        $this->state = $state === null || $state instanceof ReservationState ? $state : ReservationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::hostReservation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_COUNT = $m[0];
        self::$SCHEMA_CURRENCY_CODE = $m[1];
        self::$SCHEMA_DURATION = $m[2];
        self::$SCHEMA_END = $m[3];
        self::$SCHEMA_HOST_ID_SET = $m[4];
        self::$SCHEMA_HOST_RESERVATION_ID = $m[5];
        self::$SCHEMA_HOURLY_PRICE = $m[6];
        self::$SCHEMA_INSTANCE_FAMILY = $m[7];
        self::$SCHEMA_OFFERING_ID = $m[8];
        self::$SCHEMA_PAYMENT_OPTION = $m[9];
        self::$SCHEMA_START = $m[10];
        self::$SCHEMA_STATE = $m[11];
        self::$SCHEMA_UPFRONT_PRICE = $m[12];
        self::$SCHEMA_TAGS = $m[13];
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
        if (isset($this->count)) {
            $serializer->serializeInteger(self::$SCHEMA_COUNT, $this->count, 0);
        }
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode->value, 1);
        }
        if (isset($this->duration)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION, $this->duration, 2);
        }
        if (isset($this->end)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END, $this->end, 3);
        }
        if (isset($this->hostIdSet)) {
            $serializer->serializeList(self::$SCHEMA_HOST_ID_SET, $this->hostIdSet, 4);
        }
        if (isset($this->hostReservationId)) {
            $serializer->serializeString(self::$SCHEMA_HOST_RESERVATION_ID, $this->hostReservationId, 5);
        }
        if (isset($this->hourlyPrice)) {
            $serializer->serializeString(self::$SCHEMA_HOURLY_PRICE, $this->hourlyPrice, 6);
        }
        if (isset($this->instanceFamily)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_FAMILY, $this->instanceFamily, 7);
        }
        if (isset($this->offeringId)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_ID, $this->offeringId, 8);
        }
        if (isset($this->paymentOption)) {
            $serializer->serializeString(self::$SCHEMA_PAYMENT_OPTION, $this->paymentOption->value, 9);
        }
        if (isset($this->start)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START, $this->start, 10);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 11);
        }
        if (isset($this->upfrontPrice)) {
            $serializer->serializeString(self::$SCHEMA_UPFRONT_PRICE, $this->upfrontPrice, 12);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->count,
            1 => $this->currencyCode,
            2 => $this->duration,
            3 => $this->end,
            4 => $this->hostIdSet,
            5 => $this->hostReservationId,
            6 => $this->hourlyPrice,
            7 => $this->instanceFamily,
            8 => $this->offeringId,
            9 => $this->paymentOption,
            10 => $this->start,
            11 => $this->state,
            12 => $this->upfrontPrice,
            13 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->count,
            $this->currencyCode,
            $this->duration,
            $this->end,
            $this->hostIdSet,
            $this->hostReservationId,
            $this->hourlyPrice,
            $this->instanceFamily,
            $this->offeringId,
            $this->paymentOption,
            $this->start,
            $this->state,
            $this->upfrontPrice,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
