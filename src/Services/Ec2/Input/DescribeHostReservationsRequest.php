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

final class DescribeHostReservationsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeHostReservationsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FILTER;
    private static Schema $SCHEMA_HOST_RESERVATION_ID_SET;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filter
     * @param list<string>|null $hostReservationIdSet
     * @param ?int $maxResults The maximum number of results to return for the request in a single page. The remaining
     *        results can be seen by sending another request with the returned nextToken value. This value can be between 5
     * and
     *        500. If maxResults is given a larger value than 500, you receive an error.
     * @param ?string $nextToken The token to use to retrieve the next page of results.
     */
    public function __construct(
        public readonly ?array $filter = null,
        public readonly ?array $hostReservationIdSet = null,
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
        $s = Schemas::describeHostReservationsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FILTER = $m[0];
        self::$SCHEMA_HOST_RESERVATION_ID_SET = $m[1];
        self::$SCHEMA_MAX_RESULTS = $m[2];
        self::$SCHEMA_NEXT_TOKEN = $m[3];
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
        if (isset($this->hostReservationIdSet)) {
            $serializer->serializeList(self::$SCHEMA_HOST_RESERVATION_ID_SET, $this->hostReservationIdSet, 1);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 2);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->filter,
            1 => $this->hostReservationIdSet,
            2 => $this->maxResults,
            3 => $this->nextToken,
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
            $this->hostReservationIdSet,
            $this->maxResults,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
