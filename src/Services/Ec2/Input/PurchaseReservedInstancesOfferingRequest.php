<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ReservedInstanceLimitPrice;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for PurchaseReservedInstancesOffering.
 */
final class PurchaseReservedInstancesOfferingRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PurchaseReservedInstancesOfferingRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_RESERVED_INSTANCES_OFFERING_ID;
    private static Schema $SCHEMA_PURCHASE_TIME;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_LIMIT_PRICE;

    /**
     * @param ?int $instanceCount The number of Reserved Instances to purchase.
     * @param ?string $reservedInstancesOfferingId The ID of the Reserved Instance offering to purchase.
     * @param ?float $purchaseTime The time at which to purchase the Reserved Instance, in UTC format (for example,
     *        YYYY-MM-DDTHH:MM:SSZ).
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?ReservedInstanceLimitPrice $limitPrice Specified for Reserved Instance Marketplace offerings to limit the
     *        total order and ensure that the Reserved Instances are not purchased at unexpected prices.
     */
    public function __construct(
        public readonly ?int $instanceCount = null,
        public readonly ?string $reservedInstancesOfferingId = null,
        public readonly ?float $purchaseTime = null,
        public readonly ?bool $dryRun = null,
        public readonly ?ReservedInstanceLimitPrice $limitPrice = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::purchaseReservedInstancesOfferingRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_COUNT = $m[0];
        self::$SCHEMA_RESERVED_INSTANCES_OFFERING_ID = $m[1];
        self::$SCHEMA_PURCHASE_TIME = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_LIMIT_PRICE = $m[4];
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
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 0);
        }
        if (isset($this->reservedInstancesOfferingId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_OFFERING_ID, $this->reservedInstancesOfferingId, 1);
        }
        if (isset($this->purchaseTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_PURCHASE_TIME, $this->purchaseTime, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->limitPrice)) {
            $serializer->serializeStruct(self::$SCHEMA_LIMIT_PRICE, $this->limitPrice, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceCount,
            1 => $this->reservedInstancesOfferingId,
            2 => $this->purchaseTime,
            3 => $this->dryRun,
            4 => $this->limitPrice,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceCount,
            $this->reservedInstancesOfferingId,
            $this->purchaseTime,
            $this->dryRun,
            $this->limitPrice
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
