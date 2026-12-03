<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to list the existing recommendations for your account.
 */
final class ListRecommendationsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListRecommendationsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FILTER;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_PAGE_SIZE;

    /**
     * @param array<\Aws\Services\Sesv2\Shape\ListRecommendationsFilterKey, string>|null $filter
     * @param ?string $nextToken A token returned from a previous call to ListRecommendations to indicate the position in
     *        the list of recommendations.
     * @param ?int $pageSize The number of results to show in a single call to ListRecommendations. If the number of results
     *        is larger than the number you specified in this parameter, then the response includes a NextToken element,
     * which you
     *        can use to obtain additional results. The value you specify has to be at least 1, and can be no more than 100.
     */
    public function __construct(
        public readonly ?array $filter = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $pageSize = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listRecommendationsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FILTER = $m[0];
        self::$SCHEMA_NEXT_TOKEN = $m[1];
        self::$SCHEMA_PAGE_SIZE = $m[2];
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
        return $this->pageSize;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_PAGE_SIZE, $pageSize);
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
            $serializer->serializeMap(self::$SCHEMA_FILTER, $this->filter, 0);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 1);
        }
        if (isset($this->pageSize)) {
            $serializer->serializeInteger(self::$SCHEMA_PAGE_SIZE, $this->pageSize, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->filter,
            1 => $this->nextToken,
            2 => $this->pageSize,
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
            $this->nextToken,
            $this->pageSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
