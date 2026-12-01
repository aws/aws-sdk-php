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
 * Details about the Dedicated Host Reservation offering.
 */
final class HostOffering implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#HostOffering';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_DURATION;
    private static Schema $SCHEMA_HOURLY_PRICE;
    private static Schema $SCHEMA_INSTANCE_FAMILY;
    private static Schema $SCHEMA_OFFERING_ID;
    private static Schema $SCHEMA_PAYMENT_OPTION;
    private static Schema $SCHEMA_UPFRONT_PRICE;

    public readonly ?CurrencyCodeValues $currencyCode;
    public readonly ?PaymentOption $paymentOption;

    /**
     * @param ?CurrencyCodeValues $currencyCode The currency of the offering.
     * @param ?int $duration The duration of the offering (in seconds).
     * @param ?string $hourlyPrice The hourly price of the offering.
     * @param ?string $instanceFamily The instance family of the offering.
     * @param ?string $offeringId The ID of the offering.
     * @param ?PaymentOption $paymentOption The available payment option.
     * @param ?string $upfrontPrice The upfront price of the offering. Does not apply to No Upfront offerings.
     */
    public function __construct(
        CurrencyCodeValues|string|null $currencyCode = null,
        public readonly ?int $duration = null,
        public readonly ?string $hourlyPrice = null,
        public readonly ?string $instanceFamily = null,
        public readonly ?string $offeringId = null,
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
        $s = Schemas::hostOffering();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENCY_CODE = $m[0];
        self::$SCHEMA_DURATION = $m[1];
        self::$SCHEMA_HOURLY_PRICE = $m[2];
        self::$SCHEMA_INSTANCE_FAMILY = $m[3];
        self::$SCHEMA_OFFERING_ID = $m[4];
        self::$SCHEMA_PAYMENT_OPTION = $m[5];
        self::$SCHEMA_UPFRONT_PRICE = $m[6];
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
        if (isset($this->hourlyPrice)) {
            $serializer->serializeString(self::$SCHEMA_HOURLY_PRICE, $this->hourlyPrice, 2);
        }
        if (isset($this->instanceFamily)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_FAMILY, $this->instanceFamily, 3);
        }
        if (isset($this->offeringId)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_ID, $this->offeringId, 4);
        }
        if (isset($this->paymentOption)) {
            $serializer->serializeString(self::$SCHEMA_PAYMENT_OPTION, $this->paymentOption->value, 5);
        }
        if (isset($this->upfrontPrice)) {
            $serializer->serializeString(self::$SCHEMA_UPFRONT_PRICE, $this->upfrontPrice, 6);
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
            2 => $this->hourlyPrice,
            3 => $this->instanceFamily,
            4 => $this->offeringId,
            5 => $this->paymentOption,
            6 => $this->upfrontPrice,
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
            $this->hourlyPrice,
            $this->instanceFamily,
            $this->offeringId,
            $this->paymentOption,
            $this->upfrontPrice
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
