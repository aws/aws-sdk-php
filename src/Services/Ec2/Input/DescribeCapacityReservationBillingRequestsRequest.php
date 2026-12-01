<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CallerRole;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DescribeCapacityReservationBillingRequestsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeCapacityReservationBillingRequestsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROLE;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_IDS;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?CallerRole $role;

    /**
     * @param ?CallerRole $role Specify one of the following: odcr-owner - If you are the Capacity Reservation owner,
     *        specify this value to view requests that you have initiated. Not supported with the requested-by filter.
     *        unused-reservation-billing-owner - If you are the consumer account, specify this value to view requests that
     * have
     *        been sent to you. Not supported with the unused-reservation-billing-owner filter.
     * @param list<string>|null $capacityReservationIds
     * @param ?string $nextToken The token to use to retrieve the next page of results.
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        CallerRole|string|null $role = null,
        public readonly ?array $capacityReservationIds = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $maxResults = null,
        public readonly ?array $filters = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->role = $role === null || $role instanceof CallerRole ? $role : CallerRole::fromValue($role);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeCapacityReservationBillingRequestsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROLE = $m[0];
        self::$SCHEMA_CAPACITY_RESERVATION_IDS = $m[1];
        self::$SCHEMA_NEXT_TOKEN = $m[2];
        self::$SCHEMA_MAX_RESULTS = $m[3];
        self::$SCHEMA_FILTERS = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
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
        if (isset($this->role)) {
            $serializer->serializeString(self::$SCHEMA_ROLE, $this->role->value, 0);
        }
        if (isset($this->capacityReservationIds)) {
            $serializer->serializeList(self::$SCHEMA_CAPACITY_RESERVATION_IDS, $this->capacityReservationIds, 1);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 2);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 3);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->role,
            1 => $this->capacityReservationIds,
            2 => $this->nextToken,
            3 => $this->maxResults,
            4 => $this->filters,
            5 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->role,
            $this->capacityReservationIds,
            $this->nextToken,
            $this->maxResults,
            $this->filters,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
