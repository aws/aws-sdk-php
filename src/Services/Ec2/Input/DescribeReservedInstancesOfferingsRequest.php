<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InstanceType;
use Aws\Services\Ec2\Shape\OfferingClassType;
use Aws\Services\Ec2\Shape\OfferingTypeValues;
use Aws\Services\Ec2\Shape\RIProductDescription;
use Aws\Services\Ec2\Shape\Tenancy;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for DescribeReservedInstancesOfferings.
 */
final class DescribeReservedInstancesOfferingsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeReservedInstancesOfferingsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_INCLUDE_MARKETPLACE;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_MAX_DURATION;
    private static Schema $SCHEMA_MAX_INSTANCE_COUNT;
    private static Schema $SCHEMA_MIN_DURATION;
    private static Schema $SCHEMA_OFFERING_CLASS;
    private static Schema $SCHEMA_PRODUCT_DESCRIPTION;
    private static Schema $SCHEMA_RESERVED_INSTANCES_OFFERING_IDS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_INSTANCE_TENANCY;
    private static Schema $SCHEMA_OFFERING_TYPE;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_MAX_RESULTS;

    public readonly ?InstanceType $instanceType;
    public readonly ?OfferingClassType $offeringClass;
    public readonly ?RIProductDescription $productDescription;
    public readonly ?Tenancy $instanceTenancy;
    public readonly ?OfferingTypeValues $offeringType;

    /**
     * @param ?string $availabilityZone The Availability Zone in which the Reserved Instance can be used. Either
     *        AvailabilityZone or AvailabilityZoneId can be specified, but not both.
     * @param ?bool $includeMarketplace Include Reserved Instance Marketplace offerings in the response.
     * @param ?InstanceType $instanceType The instance type that the reservation will cover (for example, m1.small). For
     *        more information, see Amazon EC2 instance types in the Amazon EC2 User Guide.
     * @param ?int $maxDuration The maximum duration (in seconds) to filter when searching for offerings. Default: 94608000
     *        (3 years)
     * @param ?int $maxInstanceCount The maximum number of instances to filter when searching for offerings. Default: 20
     * @param ?int $minDuration The minimum duration (in seconds) to filter when searching for offerings. Default: 2592000
     *        (1 month)
     * @param ?OfferingClassType $offeringClass The offering class of the Reserved Instance. Can be standard or convertible.
     * @param ?RIProductDescription $productDescription The Reserved Instance product platform description. Instances that
     *        include (Amazon VPC) in the description are for use with Amazon VPC.
     * @param list<string>|null $reservedInstancesOfferingIds
     * @param ?string $availabilityZoneId The ID of the Availability Zone. Either AvailabilityZone or AvailabilityZoneId can
     *        be specified, but not both.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?Tenancy $instanceTenancy The tenancy of the instances covered by the reservation. A Reserved Instance with a
     *        tenancy of dedicated is applied to instances that run in a VPC on single-tenant hardware (i.e., Dedicated
     * Instances).
     *        Important: The host value cannot be used with this parameter. Use the default or dedicated values only.
     * Default:
     *        default
     * @param ?OfferingTypeValues $offeringType The Reserved Instance offering type. If you are using tools that predate the
     *        2011-11-01 API version, you only have access to the Medium Utilization Reserved Instance offering type.
     * @param ?string $nextToken The token to retrieve the next page of results.
     * @param ?int $maxResults The maximum number of results to return for the request in a single page. The remaining
     *        results of the initial request can be seen by sending another request with the returned NextToken value. The
     * maximum
     *        is 100. Default: 100
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?bool $includeMarketplace = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?int $maxDuration = null,
        public readonly ?int $maxInstanceCount = null,
        public readonly ?int $minDuration = null,
        OfferingClassType|string|null $offeringClass = null,
        RIProductDescription|string|null $productDescription = null,
        public readonly ?array $reservedInstancesOfferingIds = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $filters = null,
        Tenancy|string|null $instanceTenancy = null,
        OfferingTypeValues|string|null $offeringType = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $maxResults = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->offeringClass = $offeringClass === null || $offeringClass instanceof OfferingClassType ? $offeringClass : OfferingClassType::fromValue($offeringClass);
        $this->productDescription = $productDescription === null || $productDescription instanceof RIProductDescription ? $productDescription : RIProductDescription::fromValue($productDescription);
        $this->instanceTenancy = $instanceTenancy === null || $instanceTenancy instanceof Tenancy ? $instanceTenancy : Tenancy::fromValue($instanceTenancy);
        $this->offeringType = $offeringType === null || $offeringType instanceof OfferingTypeValues ? $offeringType : OfferingTypeValues::fromValue($offeringType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeReservedInstancesOfferingsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_INCLUDE_MARKETPLACE = $m[1];
        self::$SCHEMA_INSTANCE_TYPE = $m[2];
        self::$SCHEMA_MAX_DURATION = $m[3];
        self::$SCHEMA_MAX_INSTANCE_COUNT = $m[4];
        self::$SCHEMA_MIN_DURATION = $m[5];
        self::$SCHEMA_OFFERING_CLASS = $m[6];
        self::$SCHEMA_PRODUCT_DESCRIPTION = $m[7];
        self::$SCHEMA_RESERVED_INSTANCES_OFFERING_IDS = $m[8];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[9];
        self::$SCHEMA_DRY_RUN = $m[10];
        self::$SCHEMA_FILTERS = $m[11];
        self::$SCHEMA_INSTANCE_TENANCY = $m[12];
        self::$SCHEMA_OFFERING_TYPE = $m[13];
        self::$SCHEMA_NEXT_TOKEN = $m[14];
        self::$SCHEMA_MAX_RESULTS = $m[15];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 0);
        }
        if (isset($this->includeMarketplace)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_MARKETPLACE, $this->includeMarketplace, 1);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 2);
        }
        if (isset($this->maxDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DURATION, $this->maxDuration, 3);
        }
        if (isset($this->maxInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_INSTANCE_COUNT, $this->maxInstanceCount, 4);
        }
        if (isset($this->minDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MIN_DURATION, $this->minDuration, 5);
        }
        if (isset($this->offeringClass)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_CLASS, $this->offeringClass->value, 6);
        }
        if (isset($this->productDescription)) {
            $serializer->serializeString(self::$SCHEMA_PRODUCT_DESCRIPTION, $this->productDescription->value, 7);
        }
        if (isset($this->reservedInstancesOfferingIds)) {
            $serializer->serializeList(self::$SCHEMA_RESERVED_INSTANCES_OFFERING_IDS, $this->reservedInstancesOfferingIds, 8);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 9);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 10);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 11);
        }
        if (isset($this->instanceTenancy)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TENANCY, $this->instanceTenancy->value, 12);
        }
        if (isset($this->offeringType)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_TYPE, $this->offeringType->value, 13);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 14);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 15);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->includeMarketplace,
            2 => $this->instanceType,
            3 => $this->maxDuration,
            4 => $this->maxInstanceCount,
            5 => $this->minDuration,
            6 => $this->offeringClass,
            7 => $this->productDescription,
            8 => $this->reservedInstancesOfferingIds,
            9 => $this->availabilityZoneId,
            10 => $this->dryRun,
            11 => $this->filters,
            12 => $this->instanceTenancy,
            13 => $this->offeringType,
            14 => $this->nextToken,
            15 => $this->maxResults,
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
            $this->includeMarketplace,
            $this->instanceType,
            $this->maxDuration,
            $this->maxInstanceCount,
            $this->minDuration,
            $this->offeringClass,
            $this->productDescription,
            $this->reservedInstancesOfferingIds,
            $this->availabilityZoneId,
            $this->dryRun,
            $this->filters,
            $this->instanceTenancy,
            $this->offeringType,
            $this->nextToken,
            $this->maxResults
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
