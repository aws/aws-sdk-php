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
 * The maximum price per unit hour that you are willing to pay for a Spot Instance. We do not recommend using this
 * parameter because it can lead to increased interruptions. If you do not specify this parameter, you will pay the
 * current Spot price. If you specify a maximum price, your instances will be interrupted more frequently than if you do
 * not specify this parameter.
 */
final class SpotPrice implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotPrice';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_PRODUCT_DESCRIPTION;
    private static Schema $SCHEMA_SPOT_PRICE;
    private static Schema $SCHEMA_TIMESTAMP;

    public readonly ?InstanceType $instanceType;
    public readonly ?RIProductDescription $productDescription;

    /**
     * @param ?string $availabilityZone The Availability Zone.
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     * @param ?InstanceType $instanceType The instance type.
     * @param ?RIProductDescription $productDescription A general description of the AMI.
     * @param ?string $spotPrice The maximum price per unit hour that you are willing to pay for a Spot Instance. We do not
     *        recommend using this parameter because it can lead to increased interruptions. If you do not specify this
     * parameter,
     *        you will pay the current Spot price. If you specify a maximum price, your instances will be interrupted more
     *        frequently than if you do not specify this parameter.
     * @param ?float $timestamp The date and time the request was created, in UTC format (for example,
     *        YYYY-MM-DDTHH:MM:SSZ).
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        InstanceType|string|null $instanceType = null,
        RIProductDescription|string|null $productDescription = null,
        public readonly ?string $spotPrice = null,
        public readonly ?float $timestamp = null
    ) {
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
        $s = Schemas::spotPrice();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_INSTANCE_TYPE = $m[2];
        self::$SCHEMA_PRODUCT_DESCRIPTION = $m[3];
        self::$SCHEMA_SPOT_PRICE = $m[4];
        self::$SCHEMA_TIMESTAMP = $m[5];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 0);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 1);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 2);
        }
        if (isset($this->productDescription)) {
            $serializer->serializeString(self::$SCHEMA_PRODUCT_DESCRIPTION, $this->productDescription->value, 3);
        }
        if (isset($this->spotPrice)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_PRICE, $this->spotPrice, 4);
        }
        if (isset($this->timestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TIMESTAMP, $this->timestamp, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->availabilityZoneId,
            2 => $this->instanceType,
            3 => $this->productDescription,
            4 => $this->spotPrice,
            5 => $this->timestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->instanceType,
            $this->productDescription,
            $this->spotPrice,
            $this->timestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
