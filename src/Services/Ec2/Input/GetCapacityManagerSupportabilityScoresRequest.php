<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityUnit;
use Aws\Services\Ec2\Shape\InstanceRequirementsWithMetadataRequest;
use Aws\Services\Ec2\Shape\SupportabilityMarketType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetCapacityManagerSupportabilityScoresRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetCapacityManagerSupportabilityScoresRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MARKET_TYPE;
    private static Schema $SCHEMA_CAPACITY_AMOUNT;
    private static Schema $SCHEMA_CAPACITY_UNIT;
    private static Schema $SCHEMA_CAPACITY_AVAILABILITY_ZONE_IDS;
    private static Schema $SCHEMA_INSTANCE_TYPES;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS_WITH_METADATA;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?SupportabilityMarketType $marketType;
    public readonly ?CapacityUnit $capacityUnit;

    /**
     * @param ?SupportabilityMarketType $marketType The capacity market to score.
     * @param ?int $capacityAmount The amount of capacity that you need, in the unit that you specify for CapacityUnit. Each
     *        score is relative to this amount.
     * @param ?CapacityUnit $capacityUnit The unit for CapacityAmount.
     * @param list<string>|null $capacityAvailabilityZoneIds
     * @param list<string>|null $instanceTypes
     * @param ?InstanceRequirementsWithMetadataRequest $instanceRequirementsWithMetadata The attributes that the instance
     *        types must have, such as vCPU and memory ranges. Capacity Manager resolves the attributes into matching
     * instance
     *        types and scores each one. Specify either InstanceTypes or InstanceRequirementsWithMetadata, but not both.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        SupportabilityMarketType|string|null $marketType = null,
        public readonly ?int $capacityAmount = null,
        CapacityUnit|string|null $capacityUnit = null,
        public readonly ?array $capacityAvailabilityZoneIds = null,
        public readonly ?array $instanceTypes = null,
        public readonly ?InstanceRequirementsWithMetadataRequest $instanceRequirementsWithMetadata = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->marketType = $marketType === null || $marketType instanceof SupportabilityMarketType ? $marketType : SupportabilityMarketType::fromValue($marketType);
        $this->capacityUnit = $capacityUnit === null || $capacityUnit instanceof CapacityUnit ? $capacityUnit : CapacityUnit::fromValue($capacityUnit);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCapacityManagerSupportabilityScoresRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MARKET_TYPE = $m[0];
        self::$SCHEMA_CAPACITY_AMOUNT = $m[1];
        self::$SCHEMA_CAPACITY_UNIT = $m[2];
        self::$SCHEMA_CAPACITY_AVAILABILITY_ZONE_IDS = $m[3];
        self::$SCHEMA_INSTANCE_TYPES = $m[4];
        self::$SCHEMA_INSTANCE_REQUIREMENTS_WITH_METADATA = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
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
        if (isset($this->marketType)) {
            $serializer->serializeString(self::$SCHEMA_MARKET_TYPE, $this->marketType->value, 0);
        }
        if (isset($this->capacityAmount)) {
            $serializer->serializeInteger(self::$SCHEMA_CAPACITY_AMOUNT, $this->capacityAmount, 1);
        }
        if (isset($this->capacityUnit)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_UNIT, $this->capacityUnit->value, 2);
        }
        if (isset($this->capacityAvailabilityZoneIds)) {
            $serializer->serializeList(self::$SCHEMA_CAPACITY_AVAILABILITY_ZONE_IDS, $this->capacityAvailabilityZoneIds, 3);
        }
        if (isset($this->instanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TYPES, $this->instanceTypes, 4);
        }
        if (isset($this->instanceRequirementsWithMetadata)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS_WITH_METADATA, $this->instanceRequirementsWithMetadata, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->marketType,
            1 => $this->capacityAmount,
            2 => $this->capacityUnit,
            3 => $this->capacityAvailabilityZoneIds,
            4 => $this->instanceTypes,
            5 => $this->instanceRequirementsWithMetadata,
            6 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->marketType,
            $this->capacityAmount,
            $this->capacityUnit,
            $this->capacityAvailabilityZoneIds,
            $this->instanceTypes,
            $this->instanceRequirementsWithMetadata,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
