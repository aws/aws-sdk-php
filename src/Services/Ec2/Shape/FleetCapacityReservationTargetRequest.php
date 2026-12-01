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
 * Describes the target Capacity Reservations or Capacity Reservation Resource Groups for an EC2 Fleet that launches
 * into reserved capacity. You can specify Capacity Reservation IDs or a Capacity Reservation Resource Group ARN, but
 * not both.
 */
final class FleetCapacityReservationTargetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetCapacityReservationTargetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_IDS;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_RESOURCE_GROUP_ARNS;

    /**
     * @param list<string>|null $capacityReservationIds
     * @param list<string>|null $capacityReservationResourceGroupArns
     */
    public function __construct(
        public readonly ?array $capacityReservationIds = null,
        public readonly ?array $capacityReservationResourceGroupArns = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fleetCapacityReservationTargetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_IDS = $m[0];
        self::$SCHEMA_CAPACITY_RESERVATION_RESOURCE_GROUP_ARNS = $m[1];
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
        if (isset($this->capacityReservationIds)) {
            $serializer->serializeList(self::$SCHEMA_CAPACITY_RESERVATION_IDS, $this->capacityReservationIds, 0);
        }
        if (isset($this->capacityReservationResourceGroupArns)) {
            $serializer->serializeList(self::$SCHEMA_CAPACITY_RESERVATION_RESOURCE_GROUP_ARNS, $this->capacityReservationResourceGroupArns, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationIds,
            1 => $this->capacityReservationResourceGroupArns,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityReservationIds,
            $this->capacityReservationResourceGroupArns
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
