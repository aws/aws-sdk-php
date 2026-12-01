<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the output of PurchaseReservedInstancesOffering.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class PurchaseReservedInstancesOfferingResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PurchaseReservedInstancesOfferingResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESERVED_INSTANCES_ID;

    /**
     * @param ?string $reservedInstancesId The IDs of the purchased Reserved Instances. If your purchase crosses into a
     *        discounted pricing tier, the final Reserved Instances IDs might change. For more information, see Crossing
     * pricing
     *        tiers in the Amazon EC2 User Guide.
     */
    public function __construct(
        public readonly ?string $reservedInstancesId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::purchaseReservedInstancesOfferingResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESERVED_INSTANCES_ID = $m[0];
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
        if (isset($this->reservedInstancesId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_ID, $this->reservedInstancesId, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reservedInstancesId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reservedInstancesId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
