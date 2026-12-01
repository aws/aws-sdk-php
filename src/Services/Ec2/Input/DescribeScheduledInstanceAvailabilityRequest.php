<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ScheduledInstanceRecurrenceRequest;
use Aws\Services\Ec2\Shape\SlotDateTimeRangeRequest;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for DescribeScheduledInstanceAvailability.
 */
final class DescribeScheduledInstanceAvailabilityRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeScheduledInstanceAvailabilityRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FIRST_SLOT_START_TIME_RANGE;
    private static Schema $SCHEMA_RECURRENCE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_MAX_SLOT_DURATION_IN_HOURS;
    private static Schema $SCHEMA_MIN_SLOT_DURATION_IN_HOURS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param ?SlotDateTimeRangeRequest $firstSlotStartTimeRange The time period for the first schedule to start.
     * @param ?ScheduledInstanceRecurrenceRequest $recurrence The schedule recurrence.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?int $maxResults The maximum number of results to return in a single call. This value can be between 5 and
     *        300. The default value is 300. To retrieve the remaining results, make another call with the returned
     * NextToken
     *        value.
     * @param ?int $maxSlotDurationInHours The maximum available duration, in hours. This value must be greater than
     *        MinSlotDurationInHours and less than 1,720.
     * @param ?int $minSlotDurationInHours The minimum available duration, in hours. The minimum required duration is 1,200
     *        hours per year. For example, the minimum daily schedule is 4 hours, the minimum weekly schedule is 24 hours,
     * and the
     *        minimum monthly schedule is 100 hours.
     * @param ?string $nextToken The token for the next set of results.
     */
    public function __construct(
        public readonly ?SlotDateTimeRangeRequest $firstSlotStartTimeRange = null,
        public readonly ?ScheduledInstanceRecurrenceRequest $recurrence = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $filters = null,
        public readonly ?int $maxResults = null,
        public readonly ?int $maxSlotDurationInHours = null,
        public readonly ?int $minSlotDurationInHours = null,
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
        $s = Schemas::describeScheduledInstanceAvailabilityRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FIRST_SLOT_START_TIME_RANGE = $m[0];
        self::$SCHEMA_RECURRENCE = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_FILTERS = $m[3];
        self::$SCHEMA_MAX_RESULTS = $m[4];
        self::$SCHEMA_MAX_SLOT_DURATION_IN_HOURS = $m[5];
        self::$SCHEMA_MIN_SLOT_DURATION_IN_HOURS = $m[6];
        self::$SCHEMA_NEXT_TOKEN = $m[7];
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
        if (isset($this->firstSlotStartTimeRange)) {
            $serializer->serializeStruct(self::$SCHEMA_FIRST_SLOT_START_TIME_RANGE, $this->firstSlotStartTimeRange, 0);
        }
        if (isset($this->recurrence)) {
            $serializer->serializeStruct(self::$SCHEMA_RECURRENCE, $this->recurrence, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 3);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 4);
        }
        if (isset($this->maxSlotDurationInHours)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_SLOT_DURATION_IN_HOURS, $this->maxSlotDurationInHours, 5);
        }
        if (isset($this->minSlotDurationInHours)) {
            $serializer->serializeInteger(self::$SCHEMA_MIN_SLOT_DURATION_IN_HOURS, $this->minSlotDurationInHours, 6);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->firstSlotStartTimeRange,
            1 => $this->recurrence,
            2 => $this->dryRun,
            3 => $this->filters,
            4 => $this->maxResults,
            5 => $this->maxSlotDurationInHours,
            6 => $this->minSlotDurationInHours,
            7 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->firstSlotStartTimeRange,
            $this->recurrence,
            $this->dryRun,
            $this->filters,
            $this->maxResults,
            $this->maxSlotDurationInHours,
            $this->minSlotDurationInHours,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
