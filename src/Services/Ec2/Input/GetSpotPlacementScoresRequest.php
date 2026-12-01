<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InstanceRequirementsWithMetadataRequest;
use Aws\Services\Ec2\Shape\TargetCapacityUnitType;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetSpotPlacementScoresRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetSpotPlacementScoresRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TARGET_CAPACITY;
    private static Schema $SCHEMA_INSTANCE_TYPES;
    private static Schema $SCHEMA_TARGET_CAPACITY_UNIT_TYPE;
    private static Schema $SCHEMA_SINGLE_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_REGION_NAMES;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS_WITH_METADATA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_INCLUDE_LOCAL_ZONES;

    public readonly ?TargetCapacityUnitType $targetCapacityUnitType;

    /**
     * @param ?int $targetCapacity The target capacity.
     * @param list<string>|null $instanceTypes
     * @param ?TargetCapacityUnitType $targetCapacityUnitType The unit for the target capacity.
     * @param ?bool $singleAvailabilityZone Specify true so that the response returns a list of scored Availability Zones.
     *        Otherwise, the response returns a list of scored Regions. A list of scored Availability Zones is useful if you
     * want
     *        to launch all of your Spot capacity into a single Availability Zone.
     * @param list<string>|null $regionNames
     * @param ?InstanceRequirementsWithMetadataRequest $instanceRequirementsWithMetadata The attributes for the instance
     *        types. When you specify instance attributes, Amazon EC2 will identify instance types with those attributes. If
     * you
     *        specify InstanceRequirementsWithMetadata, you can't specify InstanceTypes.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     * @param ?string $nextToken The token returned from a previous paginated request. Pagination continues from the end of
     *        the items returned by the previous request.
     * @param ?bool $includeLocalZones Specify true so that the response returns scores that include Local Zones. Otherwise,
     *        the response ignores Local Zones. When you request regional scores, Local Zone capacity counts toward its
     * parent
     *        Region.
     */
    public function __construct(
        public readonly ?int $targetCapacity = null,
        public readonly ?array $instanceTypes = null,
        TargetCapacityUnitType|string|null $targetCapacityUnitType = null,
        public readonly ?bool $singleAvailabilityZone = null,
        public readonly ?array $regionNames = null,
        public readonly ?InstanceRequirementsWithMetadataRequest $instanceRequirementsWithMetadata = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null,
        public readonly ?bool $includeLocalZones = null
    ) {
        $this->targetCapacityUnitType = $targetCapacityUnitType === null || $targetCapacityUnitType instanceof TargetCapacityUnitType ? $targetCapacityUnitType : TargetCapacityUnitType::fromValue($targetCapacityUnitType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getSpotPlacementScoresRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TARGET_CAPACITY = $m[0];
        self::$SCHEMA_INSTANCE_TYPES = $m[1];
        self::$SCHEMA_TARGET_CAPACITY_UNIT_TYPE = $m[2];
        self::$SCHEMA_SINGLE_AVAILABILITY_ZONE = $m[3];
        self::$SCHEMA_REGION_NAMES = $m[4];
        self::$SCHEMA_INSTANCE_REQUIREMENTS_WITH_METADATA = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
        self::$SCHEMA_MAX_RESULTS = $m[7];
        self::$SCHEMA_NEXT_TOKEN = $m[8];
        self::$SCHEMA_INCLUDE_LOCAL_ZONES = $m[9];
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
     * Get the pagination token.
     */
    public function getPaginationToken(): ?string
    {
        return $this->nextToken;
    }

    /**
     * Create a copy with a pagination token.
     *
     * @param string|array<array-key, mixed>|null $token Token of type `string|null`.
     */
    public function withPaginationToken(string|array|null $token): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_NEXT_TOKEN, $token);
    }

    /**
     * Get the pagination page size.
     */
    public function getPaginationPageSize(): ?int
    {
        return $this->maxResults;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MAX_RESULTS, $pageSize);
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
        if (isset($this->targetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_CAPACITY, $this->targetCapacity, 0);
        }
        if (isset($this->instanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TYPES, $this->instanceTypes, 1);
        }
        if (isset($this->targetCapacityUnitType)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_CAPACITY_UNIT_TYPE, $this->targetCapacityUnitType->value, 2);
        }
        if (isset($this->singleAvailabilityZone)) {
            $serializer->serializeBoolean(self::$SCHEMA_SINGLE_AVAILABILITY_ZONE, $this->singleAvailabilityZone, 3);
        }
        if (isset($this->regionNames)) {
            $serializer->serializeList(self::$SCHEMA_REGION_NAMES, $this->regionNames, 4);
        }
        if (isset($this->instanceRequirementsWithMetadata)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS_WITH_METADATA, $this->instanceRequirementsWithMetadata, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 7);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 8);
        }
        if (isset($this->includeLocalZones)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_LOCAL_ZONES, $this->includeLocalZones, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->targetCapacity,
            1 => $this->instanceTypes,
            2 => $this->targetCapacityUnitType,
            3 => $this->singleAvailabilityZone,
            4 => $this->regionNames,
            5 => $this->instanceRequirementsWithMetadata,
            6 => $this->dryRun,
            7 => $this->maxResults,
            8 => $this->nextToken,
            9 => $this->includeLocalZones,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->targetCapacity,
            $this->instanceTypes,
            $this->targetCapacityUnitType,
            $this->singleAvailabilityZone,
            $this->regionNames,
            $this->instanceRequirementsWithMetadata,
            $this->dryRun,
            $this->maxResults,
            $this->nextToken,
            $this->includeLocalZones
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
