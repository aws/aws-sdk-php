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
 * Describes a Reserved Instance.
 */
final class ReservedInstances implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedInstances';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_INSTANCE_TENANCY;
    private static Schema $SCHEMA_OFFERING_CLASS;
    private static Schema $SCHEMA_OFFERING_TYPE;
    private static Schema $SCHEMA_RECURRING_CHARGES;
    private static Schema $SCHEMA_SCOPE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_RESERVED_INSTANCES_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_START;
    private static Schema $SCHEMA_END;
    private static Schema $SCHEMA_DURATION;
    private static Schema $SCHEMA_USAGE_PRICE;
    private static Schema $SCHEMA_FIXED_PRICE;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_PRODUCT_DESCRIPTION;
    private static Schema $SCHEMA_STATE;

    public readonly ?CurrencyCodeValues $currencyCode;
    public readonly ?Tenancy $instanceTenancy;
    public readonly ?OfferingClassType $offeringClass;
    public readonly ?OfferingTypeValues $offeringType;
    public readonly ?scope $scope;
    public readonly ?InstanceType $instanceType;
    public readonly ?RIProductDescription $productDescription;
    public readonly ?ReservedInstanceState $state;

    /**
     * @param ?CurrencyCodeValues $currencyCode The currency of the Reserved Instance. It's specified using ISO 4217
     *        standard currency codes. At this time, the only supported currency is USD.
     * @param ?Tenancy $instanceTenancy The tenancy of the instance.
     * @param ?OfferingClassType $offeringClass The offering class of the Reserved Instance.
     * @param ?OfferingTypeValues $offeringType The Reserved Instance offering type.
     * @param list<\Aws\Services\Ec2\Shape\RecurringCharge>|null $recurringCharges
     * @param ?scope $scope The scope of the Reserved Instance.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     * @param ?string $reservedInstancesId The ID of the Reserved Instance.
     * @param ?InstanceType $instanceType The instance type on which the Reserved Instance can be used.
     * @param ?string $availabilityZone The Availability Zone in which the Reserved Instance can be used.
     * @param ?float $start The date and time the Reserved Instance started.
     * @param ?float $end The time when the Reserved Instance expires.
     * @param ?int $duration The duration of the Reserved Instance, in seconds.
     * @param ?float $usagePrice The usage price of the Reserved Instance, per hour.
     * @param ?float $fixedPrice The purchase price of the Reserved Instance.
     * @param ?int $instanceCount The number of reservations purchased.
     * @param ?RIProductDescription $productDescription The Reserved Instance product platform description.
     * @param ?ReservedInstanceState $state The state of the Reserved Instance purchase.
     */
    public function __construct(
        CurrencyCodeValues|string|null $currencyCode = null,
        Tenancy|string|null $instanceTenancy = null,
        OfferingClassType|string|null $offeringClass = null,
        OfferingTypeValues|string|null $offeringType = null,
        public readonly ?array $recurringCharges = null,
        scope|string|null $scope = null,
        public readonly ?array $tags = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $reservedInstancesId = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?float $start = null,
        public readonly ?float $end = null,
        public readonly ?int $duration = null,
        public readonly ?float $usagePrice = null,
        public readonly ?float $fixedPrice = null,
        public readonly ?int $instanceCount = null,
        RIProductDescription|string|null $productDescription = null,
        ReservedInstanceState|string|null $state = null
    ) {
        $this->currencyCode = $currencyCode === null || $currencyCode instanceof CurrencyCodeValues ? $currencyCode : CurrencyCodeValues::fromValue($currencyCode);
        $this->instanceTenancy = $instanceTenancy === null || $instanceTenancy instanceof Tenancy ? $instanceTenancy : Tenancy::fromValue($instanceTenancy);
        $this->offeringClass = $offeringClass === null || $offeringClass instanceof OfferingClassType ? $offeringClass : OfferingClassType::fromValue($offeringClass);
        $this->offeringType = $offeringType === null || $offeringType instanceof OfferingTypeValues ? $offeringType : OfferingTypeValues::fromValue($offeringType);
        $this->scope = $scope === null || $scope instanceof scope ? $scope : scope::fromValue($scope);
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->productDescription = $productDescription === null || $productDescription instanceof RIProductDescription ? $productDescription : RIProductDescription::fromValue($productDescription);
        $this->state = $state === null || $state instanceof ReservedInstanceState ? $state : ReservedInstanceState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservedInstances();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENCY_CODE = $m[0];
        self::$SCHEMA_INSTANCE_TENANCY = $m[1];
        self::$SCHEMA_OFFERING_CLASS = $m[2];
        self::$SCHEMA_OFFERING_TYPE = $m[3];
        self::$SCHEMA_RECURRING_CHARGES = $m[4];
        self::$SCHEMA_SCOPE = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[7];
        self::$SCHEMA_RESERVED_INSTANCES_ID = $m[8];
        self::$SCHEMA_INSTANCE_TYPE = $m[9];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[10];
        self::$SCHEMA_START = $m[11];
        self::$SCHEMA_END = $m[12];
        self::$SCHEMA_DURATION = $m[13];
        self::$SCHEMA_USAGE_PRICE = $m[14];
        self::$SCHEMA_FIXED_PRICE = $m[15];
        self::$SCHEMA_INSTANCE_COUNT = $m[16];
        self::$SCHEMA_PRODUCT_DESCRIPTION = $m[17];
        self::$SCHEMA_STATE = $m[18];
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
        if (isset($this->instanceTenancy)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TENANCY, $this->instanceTenancy->value, 1);
        }
        if (isset($this->offeringClass)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_CLASS, $this->offeringClass->value, 2);
        }
        if (isset($this->offeringType)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_TYPE, $this->offeringType->value, 3);
        }
        if (isset($this->recurringCharges)) {
            $serializer->serializeList(self::$SCHEMA_RECURRING_CHARGES, $this->recurringCharges, 4);
        }
        if (isset($this->scope)) {
            $serializer->serializeString(self::$SCHEMA_SCOPE, $this->scope->value, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 7);
        }
        if (isset($this->reservedInstancesId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_ID, $this->reservedInstancesId, 8);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 9);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 10);
        }
        if (isset($this->start)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START, $this->start, 11);
        }
        if (isset($this->end)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END, $this->end, 12);
        }
        if (isset($this->duration)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION, $this->duration, 13);
        }
        if (isset($this->usagePrice)) {
            $serializer->serializeFloat(self::$SCHEMA_USAGE_PRICE, $this->usagePrice, 14);
        }
        if (isset($this->fixedPrice)) {
            $serializer->serializeFloat(self::$SCHEMA_FIXED_PRICE, $this->fixedPrice, 15);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 16);
        }
        if (isset($this->productDescription)) {
            $serializer->serializeString(self::$SCHEMA_PRODUCT_DESCRIPTION, $this->productDescription->value, 17);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 18);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->currencyCode,
            1 => $this->instanceTenancy,
            2 => $this->offeringClass,
            3 => $this->offeringType,
            4 => $this->recurringCharges,
            5 => $this->scope,
            6 => $this->tags,
            7 => $this->availabilityZoneId,
            8 => $this->reservedInstancesId,
            9 => $this->instanceType,
            10 => $this->availabilityZone,
            11 => $this->start,
            12 => $this->end,
            13 => $this->duration,
            14 => $this->usagePrice,
            15 => $this->fixedPrice,
            16 => $this->instanceCount,
            17 => $this->productDescription,
            18 => $this->state,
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
            $this->instanceTenancy,
            $this->offeringClass,
            $this->offeringType,
            $this->recurringCharges,
            $this->scope,
            $this->tags,
            $this->availabilityZoneId,
            $this->reservedInstancesId,
            $this->instanceType,
            $this->availabilityZone,
            $this->start,
            $this->end,
            $this->duration,
            $this->usagePrice,
            $this->fixedPrice,
            $this->instanceCount,
            $this->productDescription,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
