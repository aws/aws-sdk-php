<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\RecommendationEventType;
use Aws\Services\Sesv2\Shape\SortOrder;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to list the history of a recommendation.
 */
final class ListRecommendationEventsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListRecommendationEventsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RECOMMENDATION_ID;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_SORT_ORDER;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_PAGE_SIZE;

    public readonly ?RecommendationEventType $type;
    public readonly ?SortOrder $sortOrder;

    /**
     * @param ?string $recommendationId The ID of the recommendation whose history you want to list.
     * @param ?RecommendationEventType $type Lists only the events of this type. Without it, the list has every type.
     * @param ?SortOrder $sortOrder The order of the events by Timestamp. The default is DESCENDING, which lists the newest
     *        event first.
     * @param ?string $nextToken A token returned from a previous call to ListRecommendationEvents to indicate the position
     *        in the list of events.
     * @param ?int $pageSize The maximum number of events to return in one call. Specify a value between 1 and 100. If the
     *        response includes a NextToken, use it to continue listing events.
     */
    public function __construct(
        public readonly ?string $recommendationId = null,
        RecommendationEventType|string|null $type = null,
        SortOrder|string|null $sortOrder = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $pageSize = null
    ) {
        $this->type = $type === null || $type instanceof RecommendationEventType ? $type : RecommendationEventType::fromValue($type);
        $this->sortOrder = $sortOrder === null || $sortOrder instanceof SortOrder ? $sortOrder : SortOrder::fromValue($sortOrder);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listRecommendationEventsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RECOMMENDATION_ID = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_SORT_ORDER = $m[2];
        self::$SCHEMA_NEXT_TOKEN = $m[3];
        self::$SCHEMA_PAGE_SIZE = $m[4];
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
        if (isset($this->recommendationId)) {
            $serializer->serializeString(self::$SCHEMA_RECOMMENDATION_ID, $this->recommendationId, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 1);
        }
        if (isset($this->sortOrder)) {
            $serializer->serializeString(self::$SCHEMA_SORT_ORDER, $this->sortOrder->value, 2);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 3);
        }
        if (isset($this->pageSize)) {
            $serializer->serializeInteger(self::$SCHEMA_PAGE_SIZE, $this->pageSize, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->recommendationId,
            1 => $this->type,
            2 => $this->sortOrder,
            3 => $this->nextToken,
            4 => $this->pageSize,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->recommendationId,
            $this->type,
            $this->sortOrder,
            $this->nextToken,
            $this->pageSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
