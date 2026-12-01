<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DescribeCapacityBlockOfferingsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeCapacityBlockOfferingsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_DURATION_HOURS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_START_DATE_RANGE;
    private static Schema $SCHEMA_END_DATE_RANGE;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_ULTRASERVER_TYPE;
    private static Schema $SCHEMA_ULTRASERVER_COUNT;
    private static Schema $SCHEMA_ALL_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_INSTANCE_TYPE_PREFERENCES;

    /**
     * @param ?int $capacityDurationHours The reservation duration for the Capacity Block, in hours. You must specify the
     *        duration in 1-day increments up 14 days, and in 7-day increments up to 182 days.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $instanceType The type of instance for which the Capacity Block offering reserves capacity.
     * @param ?int $instanceCount The number of instances for which to reserve capacity. Each Capacity Block can have up to
     *        64 instances, and you can have up to 256 instances across Capacity Blocks.
     * @param ?float $startDateRange The earliest start date for the Capacity Block offering.
     * @param ?float $endDateRange The latest end date for the Capacity Block offering.
     * @param ?string $nextToken The token to use to retrieve the next page of results.
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     * @param ?string $ultraserverType The EC2 UltraServer type of the Capacity Block offerings.
     * @param ?int $ultraserverCount The number of EC2 UltraServers in the offerings.
     * @param ?bool $allAvailabilityZones Include all Availability Zones and Local Zones, regardless of your opt-in status.
     *        If you do not use this parameter, the results include available offerings from all Availability Zones in the
     * Amazon
     *        Web Services Region and Local Zones you are opted into.
     * @param list<\Aws\Services\Ec2\Shape\CapacityBlockInstanceTypePreference>|null $instanceTypePreferences
     */
    public function __construct(
        public readonly ?int $capacityDurationHours = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $instanceType = null,
        public readonly ?int $instanceCount = null,
        public readonly ?float $startDateRange = null,
        public readonly ?float $endDateRange = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $ultraserverType = null,
        public readonly ?int $ultraserverCount = null,
        public readonly ?bool $allAvailabilityZones = null,
        public readonly ?array $instanceTypePreferences = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeCapacityBlockOfferingsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_DURATION_HOURS = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_INSTANCE_TYPE = $m[2];
        self::$SCHEMA_INSTANCE_COUNT = $m[3];
        self::$SCHEMA_START_DATE_RANGE = $m[4];
        self::$SCHEMA_END_DATE_RANGE = $m[5];
        self::$SCHEMA_NEXT_TOKEN = $m[6];
        self::$SCHEMA_MAX_RESULTS = $m[7];
        self::$SCHEMA_ULTRASERVER_TYPE = $m[8];
        self::$SCHEMA_ULTRASERVER_COUNT = $m[9];
        self::$SCHEMA_ALL_AVAILABILITY_ZONES = $m[10];
        self::$SCHEMA_INSTANCE_TYPE_PREFERENCES = $m[11];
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
        if (isset($this->capacityDurationHours)) {
            $serializer->serializeInteger(self::$SCHEMA_CAPACITY_DURATION_HOURS, $this->capacityDurationHours, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 2);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 3);
        }
        if (isset($this->startDateRange)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE_RANGE, $this->startDateRange, 4);
        }
        if (isset($this->endDateRange)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE_RANGE, $this->endDateRange, 5);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 6);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 7);
        }
        if (isset($this->ultraserverType)) {
            $serializer->serializeString(self::$SCHEMA_ULTRASERVER_TYPE, $this->ultraserverType, 8);
        }
        if (isset($this->ultraserverCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ULTRASERVER_COUNT, $this->ultraserverCount, 9);
        }
        if (isset($this->allAvailabilityZones)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALL_AVAILABILITY_ZONES, $this->allAvailabilityZones, 10);
        }
        if (isset($this->instanceTypePreferences)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TYPE_PREFERENCES, $this->instanceTypePreferences, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityDurationHours,
            1 => $this->dryRun,
            2 => $this->instanceType,
            3 => $this->instanceCount,
            4 => $this->startDateRange,
            5 => $this->endDateRange,
            6 => $this->nextToken,
            7 => $this->maxResults,
            8 => $this->ultraserverType,
            9 => $this->ultraserverCount,
            10 => $this->allAvailabilityZones,
            11 => $this->instanceTypePreferences,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityDurationHours,
            $this->dryRun,
            $this->instanceType,
            $this->instanceCount,
            $this->startDateRange,
            $this->endDateRange,
            $this->nextToken,
            $this->maxResults,
            $this->ultraserverType,
            $this->ultraserverCount,
            $this->allAvailabilityZones,
            $this->instanceTypePreferences
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
