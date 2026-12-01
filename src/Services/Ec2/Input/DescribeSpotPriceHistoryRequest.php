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

/**
 * Contains the parameters for DescribeSpotPriceHistory.
 */
final class DescribeSpotPriceHistoryRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeSpotPriceHistoryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_END_TIME;
    private static Schema $SCHEMA_INSTANCE_TYPES;
    private static Schema $SCHEMA_PRODUCT_DESCRIPTIONS;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param ?string $availabilityZoneId Filters the results by the specified ID of the Availability Zone. Either
     *        AvailabilityZone or AvailabilityZoneId can be specified, but not both
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?float $startTime The date and time, up to the past 90 days, from which to start retrieving the price history
     *        data, in UTC format (for example, YYYY-MM-DDTHH:MM:SSZ).
     * @param ?float $endTime The date and time, up to the current date, from which to stop retrieving the price history
     *        data, in UTC format (for example, YYYY-MM-DDTHH:MM:SSZ).
     * @param list<\Aws\Services\Ec2\Shape\InstanceType>|null $instanceTypes
     * @param list<string>|null $productDescriptions
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?string $availabilityZone Filters the results by the specified Availability Zone. Either AvailabilityZone or
     *        AvailabilityZoneId can be specified, but not both
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     * @param ?string $nextToken The token returned from a previous paginated request. Pagination continues from the end of
     *        the items returned by the previous request.
     */
    public function __construct(
        public readonly ?string $availabilityZoneId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?float $startTime = null,
        public readonly ?float $endTime = null,
        public readonly ?array $instanceTypes = null,
        public readonly ?array $productDescriptions = null,
        public readonly ?array $filters = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeSpotPriceHistoryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_START_TIME = $m[2];
        self::$SCHEMA_END_TIME = $m[3];
        self::$SCHEMA_INSTANCE_TYPES = $m[4];
        self::$SCHEMA_PRODUCT_DESCRIPTIONS = $m[5];
        self::$SCHEMA_FILTERS = $m[6];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[7];
        self::$SCHEMA_MAX_RESULTS = $m[8];
        self::$SCHEMA_NEXT_TOKEN = $m[9];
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
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 2);
        }
        if (isset($this->endTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIME, $this->endTime, 3);
        }
        if (isset($this->instanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TYPES, $this->instanceTypes, 4);
        }
        if (isset($this->productDescriptions)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_DESCRIPTIONS, $this->productDescriptions, 5);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 6);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 7);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 8);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZoneId,
            1 => $this->dryRun,
            2 => $this->startTime,
            3 => $this->endTime,
            4 => $this->instanceTypes,
            5 => $this->productDescriptions,
            6 => $this->filters,
            7 => $this->availabilityZone,
            8 => $this->maxResults,
            9 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZoneId,
            $this->dryRun,
            $this->startTime,
            $this->endTime,
            $this->instanceTypes,
            $this->productDescriptions,
            $this->filters,
            $this->availabilityZone,
            $this->maxResults,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
