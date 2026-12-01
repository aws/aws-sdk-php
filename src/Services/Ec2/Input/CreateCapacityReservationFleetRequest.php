<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\FleetCapacityReservationTenancy;
use Aws\Services\Ec2\Shape\FleetInstanceMatchCriteria;
use Aws\Services\Ec2\Shape\InstanceRequirementsRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateCapacityReservationFleetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateCapacityReservationFleetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOTAL_TARGET_CAPACITY;
    private static Schema $SCHEMA_ALLOCATION_STRATEGY;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_INSTANCE_TYPE_SPECIFICATIONS;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_INSTANCE_MATCH_CRITERIA;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?FleetCapacityReservationTenancy $tenancy;
    public readonly ?FleetInstanceMatchCriteria $instanceMatchCriteria;

    /**
     * @param ?int $totalTargetCapacity The total number of capacity units to be reserved by the Capacity Reservation Fleet.
     *        This value, together with the instance type weights that you assign to each instance type used by the Fleet
     * determine
     *        the number of instances for which the Fleet reserves capacity. Both values are based on units that make sense
     * for
     *        your workload. For more information, see Total target capacity in the Amazon EC2 User Guide.
     * @param ?string $allocationStrategy The strategy used by the Capacity Reservation Fleet to determine which of the
     *        specified instance types to use. Currently, only the prioritized allocation strategy is supported. For more
     *        information, see Allocation strategy in the Amazon EC2 User Guide. Valid values: prioritized
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param list<\Aws\Services\Ec2\Shape\ReservationFleetInstanceSpecification>|null $instanceTypeSpecifications
     * @param ?InstanceRequirementsRequest $instanceRequirements Reserved for internal use.
     * @param ?string $availabilityZone Reserved for internal use.
     * @param ?string $availabilityZoneId Reserved for internal use.
     * @param ?FleetCapacityReservationTenancy $tenancy Indicates the tenancy of the Capacity Reservation Fleet. All
     *        Capacity Reservations in the Fleet inherit this tenancy. The Capacity Reservation Fleet can have one of the
     * following
     *        tenancy settings: default - The Capacity Reservation Fleet is created on hardware that is shared with other
     * Amazon
     *        Web Services accounts. dedicated - The Capacity Reservations are created on single-tenant hardware that is
     * dedicated
     *        to a single Amazon Web Services account.
     * @param ?float $endDate The date and time at which the Capacity Reservation Fleet expires. When the Capacity
     *        Reservation Fleet expires, its state changes to expired and all of the Capacity Reservations in the Fleet
     * expire. The
     *        Capacity Reservation Fleet expires within an hour after the specified time. For example, if you specify
     * 5/31/2019,
     *        13:30:55, the Capacity Reservation Fleet is guaranteed to expire between 13:30:55 and 14:30:55 on 5/31/2019.
     * @param ?FleetInstanceMatchCriteria $instanceMatchCriteria Indicates the type of instance launches that the Capacity
     *        Reservation Fleet accepts. All Capacity Reservations in the Fleet inherit this instance matching criteria.
     * Currently,
     *        Capacity Reservation Fleets support open instance matching criteria only. This means that instances that have
     *        matching attributes (instance type, platform, and Availability Zone) run in the Capacity Reservations
     * automatically.
     *        Instances do not need to explicitly target a Capacity Reservation Fleet to use its reserved capacity.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?int $totalTargetCapacity = null,
        public readonly ?string $allocationStrategy = null,
        public readonly ?string $clientToken = null,
        public readonly ?array $instanceTypeSpecifications = null,
        public readonly ?InstanceRequirementsRequest $instanceRequirements = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        FleetCapacityReservationTenancy|string|null $tenancy = null,
        public readonly ?float $endDate = null,
        FleetInstanceMatchCriteria|string|null $instanceMatchCriteria = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->tenancy = $tenancy === null || $tenancy instanceof FleetCapacityReservationTenancy ? $tenancy : FleetCapacityReservationTenancy::fromValue($tenancy);
        $this->instanceMatchCriteria = $instanceMatchCriteria === null || $instanceMatchCriteria instanceof FleetInstanceMatchCriteria ? $instanceMatchCriteria : FleetInstanceMatchCriteria::fromValue($instanceMatchCriteria);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createCapacityReservationFleetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOTAL_TARGET_CAPACITY = $m[0];
        self::$SCHEMA_ALLOCATION_STRATEGY = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_INSTANCE_TYPE_SPECIFICATIONS = $m[3];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[6];
        self::$SCHEMA_TENANCY = $m[7];
        self::$SCHEMA_END_DATE = $m[8];
        self::$SCHEMA_INSTANCE_MATCH_CRITERIA = $m[9];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[10];
        self::$SCHEMA_DRY_RUN = $m[11];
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
        if (isset($this->totalTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_TARGET_CAPACITY, $this->totalTargetCapacity, 0);
        }
        if (isset($this->allocationStrategy)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_STRATEGY, $this->allocationStrategy, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->instanceTypeSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TYPE_SPECIFICATIONS, $this->instanceTypeSpecifications, 3);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 4);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 5);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 6);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 7);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 8);
        }
        if (isset($this->instanceMatchCriteria)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_MATCH_CRITERIA, $this->instanceMatchCriteria->value, 9);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 10);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->totalTargetCapacity,
            1 => $this->allocationStrategy,
            2 => $this->clientToken,
            3 => $this->instanceTypeSpecifications,
            4 => $this->instanceRequirements,
            5 => $this->availabilityZone,
            6 => $this->availabilityZoneId,
            7 => $this->tenancy,
            8 => $this->endDate,
            9 => $this->instanceMatchCriteria,
            10 => $this->tagSpecifications,
            11 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->totalTargetCapacity,
            $this->allocationStrategy,
            $this->clientToken,
            $this->instanceTypeSpecifications,
            $this->instanceRequirements,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->tenancy,
            $this->endDate,
            $this->instanceMatchCriteria,
            $this->tagSpecifications,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
