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

final class DescribeHostReservationOfferingsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeHostReservationOfferingsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FILTER;
    private static Schema $SCHEMA_MAX_DURATION;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_MIN_DURATION;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_OFFERING_ID;

    /**
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filter
     * @param ?int $maxDuration This is the maximum duration of the reservation to purchase, specified in seconds.
     *        Reservations are available in one-year and three-year terms. The number of seconds specified must be the
     * number of
     *        seconds in a year (365x24x60x60) times one of the supported durations (1 or 3). For example, specify 94608000
     * for
     *        three years.
     * @param ?int $maxResults The maximum number of results to return for the request in a single page. The remaining
     *        results can be seen by sending another request with the returned nextToken value. This value can be between 5
     * and
     *        500. If maxResults is given a larger value than 500, you receive an error.
     * @param ?int $minDuration This is the minimum duration of the reservation you'd like to purchase, specified in
     *        seconds. Reservations are available in one-year and three-year terms. The number of seconds specified must be
     * the
     *        number of seconds in a year (365x24x60x60) times one of the supported durations (1 or 3). For example, specify
     *        31536000 for one year.
     * @param ?string $nextToken The token to use to retrieve the next page of results.
     * @param ?string $offeringId The ID of the reservation offering.
     */
    public function __construct(
        public readonly ?array $filter = null,
        public readonly ?int $maxDuration = null,
        public readonly ?int $maxResults = null,
        public readonly ?int $minDuration = null,
        public readonly ?string $nextToken = null,
        public readonly ?string $offeringId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeHostReservationOfferingsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FILTER = $m[0];
        self::$SCHEMA_MAX_DURATION = $m[1];
        self::$SCHEMA_MAX_RESULTS = $m[2];
        self::$SCHEMA_MIN_DURATION = $m[3];
        self::$SCHEMA_NEXT_TOKEN = $m[4];
        self::$SCHEMA_OFFERING_ID = $m[5];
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
        if (isset($this->filter)) {
            $serializer->serializeList(self::$SCHEMA_FILTER, $this->filter, 0);
        }
        if (isset($this->maxDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DURATION, $this->maxDuration, 1);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 2);
        }
        if (isset($this->minDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_MIN_DURATION, $this->minDuration, 3);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 4);
        }
        if (isset($this->offeringId)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_ID, $this->offeringId, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->filter,
            1 => $this->maxDuration,
            2 => $this->maxResults,
            3 => $this->minDuration,
            4 => $this->nextToken,
            5 => $this->offeringId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->filter,
            $this->maxDuration,
            $this->maxResults,
            $this->minDuration,
            $this->nextToken,
            $this->offeringId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
