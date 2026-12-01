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
 * Describes a Reserved Instance offering.
 */
final class ReservedInstancesOffering implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedInstancesOffering';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_INSTANCE_TENANCY;
    private static Schema $SCHEMA_MARKETPLACE;
    private static Schema $SCHEMA_OFFERING_CLASS;
    private static Schema $SCHEMA_OFFERING_TYPE;
    private static Schema $SCHEMA_PRICING_DETAILS;
    private static Schema $SCHEMA_RECURRING_CHARGES;
    private static Schema $SCHEMA_SCOPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_RESERVED_INSTANCES_OFFERING_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_DURATION;
    private static Schema $SCHEMA_USAGE_PRICE;
    private static Schema $SCHEMA_FIXED_PRICE;
    private static Schema $SCHEMA_PRODUCT_DESCRIPTION;

    public readonly ?CurrencyCodeValues $currencyCode;
    public readonly ?Tenancy $instanceTenancy;
    public readonly ?OfferingClassType $offeringClass;
    public readonly ?OfferingTypeValues $offeringType;
    public readonly ?scope $scope;
    public readonly ?InstanceType $instanceType;
    public readonly ?RIProductDescription $productDescription;

    /**
     * @param ?CurrencyCodeValues $currencyCode The currency of the Reserved Instance offering you are purchasing. It's
     *        specified using ISO 4217 standard currency codes. At this time, the only supported currency is USD.
     * @param ?Tenancy $instanceTenancy The tenancy of the instance.
     * @param ?bool $marketplace Indicates whether the offering is available through the Reserved Instance Marketplace
     *        (resale) or Amazon Web Services. If it's a Reserved Instance Marketplace offering, this is true.
     * @param ?OfferingClassType $offeringClass If convertible it can be exchanged for Reserved Instances of the same or
     *        higher monetary value, with different configurations. If standard, it is not possible to perform an exchange.
     * @param ?OfferingTypeValues $offeringType The Reserved Instance offering type.
     * @param list<\Aws\Services\Ec2\Shape\PricingDetail>|null $pricingDetails
     * @param list<\Aws\Services\Ec2\Shape\RecurringCharge>|null $recurringCharges
     * @param ?scope $scope Whether the Reserved Instance is applied to instances in a Region or an Availability Zone.
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     * @param ?string $reservedInstancesOfferingId The ID of the Reserved Instance offering. This is the offering ID used in
     *        GetReservedInstancesExchangeQuote to confirm that an exchange can be made.
     * @param ?InstanceType $instanceType The instance type on which the Reserved Instance can be used.
     * @param ?string $availabilityZone The Availability Zone in which the Reserved Instance can be used.
     * @param ?int $duration The duration of the Reserved Instance, in seconds.
     * @param ?float $usagePrice The usage price of the Reserved Instance, per hour.
     * @param ?float $fixedPrice The purchase price of the Reserved Instance.
     * @param ?RIProductDescription $productDescription The Reserved Instance product platform description.
     */
    public function __construct(
        CurrencyCodeValues|string|null $currencyCode = null,
        Tenancy|string|null $instanceTenancy = null,
        public readonly ?bool $marketplace = null,
        OfferingClassType|string|null $offeringClass = null,
        OfferingTypeValues|string|null $offeringType = null,
        public readonly ?array $pricingDetails = null,
        public readonly ?array $recurringCharges = null,
        scope|string|null $scope = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $reservedInstancesOfferingId = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?int $duration = null,
        public readonly ?float $usagePrice = null,
        public readonly ?float $fixedPrice = null,
        RIProductDescription|string|null $productDescription = null
    ) {
        $this->currencyCode = $currencyCode === null || $currencyCode instanceof CurrencyCodeValues ? $currencyCode : CurrencyCodeValues::fromValue($currencyCode);
        $this->instanceTenancy = $instanceTenancy === null || $instanceTenancy instanceof Tenancy ? $instanceTenancy : Tenancy::fromValue($instanceTenancy);
        $this->offeringClass = $offeringClass === null || $offeringClass instanceof OfferingClassType ? $offeringClass : OfferingClassType::fromValue($offeringClass);
        $this->offeringType = $offeringType === null || $offeringType instanceof OfferingTypeValues ? $offeringType : OfferingTypeValues::fromValue($offeringType);
        $this->scope = $scope === null || $scope instanceof scope ? $scope : scope::fromValue($scope);
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->productDescription = $productDescription === null || $productDescription instanceof RIProductDescription ? $productDescription : RIProductDescription::fromValue($productDescription);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservedInstancesOffering();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CURRENCY_CODE = $m[0];
        self::$SCHEMA_INSTANCE_TENANCY = $m[1];
        self::$SCHEMA_MARKETPLACE = $m[2];
        self::$SCHEMA_OFFERING_CLASS = $m[3];
        self::$SCHEMA_OFFERING_TYPE = $m[4];
        self::$SCHEMA_PRICING_DETAILS = $m[5];
        self::$SCHEMA_RECURRING_CHARGES = $m[6];
        self::$SCHEMA_SCOPE = $m[7];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[8];
        self::$SCHEMA_RESERVED_INSTANCES_OFFERING_ID = $m[9];
        self::$SCHEMA_INSTANCE_TYPE = $m[10];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[11];
        self::$SCHEMA_DURATION = $m[12];
        self::$SCHEMA_USAGE_PRICE = $m[13];
        self::$SCHEMA_FIXED_PRICE = $m[14];
        self::$SCHEMA_PRODUCT_DESCRIPTION = $m[15];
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
        if (isset($this->marketplace)) {
            $serializer->serializeBoolean(self::$SCHEMA_MARKETPLACE, $this->marketplace, 2);
        }
        if (isset($this->offeringClass)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_CLASS, $this->offeringClass->value, 3);
        }
        if (isset($this->offeringType)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_TYPE, $this->offeringType->value, 4);
        }
        if (isset($this->pricingDetails)) {
            $serializer->serializeList(self::$SCHEMA_PRICING_DETAILS, $this->pricingDetails, 5);
        }
        if (isset($this->recurringCharges)) {
            $serializer->serializeList(self::$SCHEMA_RECURRING_CHARGES, $this->recurringCharges, 6);
        }
        if (isset($this->scope)) {
            $serializer->serializeString(self::$SCHEMA_SCOPE, $this->scope->value, 7);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 8);
        }
        if (isset($this->reservedInstancesOfferingId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_OFFERING_ID, $this->reservedInstancesOfferingId, 9);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 10);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 11);
        }
        if (isset($this->duration)) {
            $serializer->serializeInteger(self::$SCHEMA_DURATION, $this->duration, 12);
        }
        if (isset($this->usagePrice)) {
            $serializer->serializeFloat(self::$SCHEMA_USAGE_PRICE, $this->usagePrice, 13);
        }
        if (isset($this->fixedPrice)) {
            $serializer->serializeFloat(self::$SCHEMA_FIXED_PRICE, $this->fixedPrice, 14);
        }
        if (isset($this->productDescription)) {
            $serializer->serializeString(self::$SCHEMA_PRODUCT_DESCRIPTION, $this->productDescription->value, 15);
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
            2 => $this->marketplace,
            3 => $this->offeringClass,
            4 => $this->offeringType,
            5 => $this->pricingDetails,
            6 => $this->recurringCharges,
            7 => $this->scope,
            8 => $this->availabilityZoneId,
            9 => $this->reservedInstancesOfferingId,
            10 => $this->instanceType,
            11 => $this->availabilityZone,
            12 => $this->duration,
            13 => $this->usagePrice,
            14 => $this->fixedPrice,
            15 => $this->productDescription,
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
            $this->marketplace,
            $this->offeringClass,
            $this->offeringType,
            $this->pricingDetails,
            $this->recurringCharges,
            $this->scope,
            $this->availabilityZoneId,
            $this->reservedInstancesOfferingId,
            $this->instanceType,
            $this->availabilityZone,
            $this->duration,
            $this->usagePrice,
            $this->fixedPrice,
            $this->productDescription
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
