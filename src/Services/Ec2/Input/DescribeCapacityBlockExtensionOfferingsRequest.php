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

final class DescribeCapacityBlockExtensionOfferingsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeCapacityBlockExtensionOfferingsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_DURATION_HOURS;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_MAX_RESULTS;

    /**
     * @param ?int $capacityBlockExtensionDurationHours The duration of the Capacity Block extension offering in hours.
     * @param ?string $capacityReservationId The ID of the Capacity reservation to be extended.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $nextToken The token to use to retrieve the next page of results.
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     */
    public function __construct(
        public readonly ?int $capacityBlockExtensionDurationHours = null,
        public readonly ?string $capacityReservationId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $maxResults = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeCapacityBlockExtensionOfferingsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_DURATION_HOURS = $m[0];
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_NEXT_TOKEN = $m[3];
        self::$SCHEMA_MAX_RESULTS = $m[4];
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
        if (isset($this->capacityBlockExtensionDurationHours)) {
            $serializer->serializeInteger(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_DURATION_HOURS, $this->capacityBlockExtensionDurationHours, 0);
        }
        if (isset($this->capacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_ID, $this->capacityReservationId, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 3);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityBlockExtensionDurationHours,
            1 => $this->capacityReservationId,
            2 => $this->dryRun,
            3 => $this->nextToken,
            4 => $this->maxResults,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityBlockExtensionDurationHours,
            $this->capacityReservationId,
            $this->dryRun,
            $this->nextToken,
            $this->maxResults
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
