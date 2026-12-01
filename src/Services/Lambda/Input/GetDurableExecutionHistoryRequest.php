<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetDurableExecutionHistoryRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#GetDurableExecutionHistoryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DURABLE_EXECUTION_ARN;
    private static Schema $SCHEMA_INCLUDE_EXECUTION_DATA;
    private static Schema $SCHEMA_MAX_ITEMS;
    private static Schema $SCHEMA_MARKER;
    private static Schema $SCHEMA_REVERSE_ORDER;

    /**
     * @param ?string $durableExecutionArn The Amazon Resource Name (ARN) of the durable execution.
     * @param ?bool $includeExecutionData Specifies whether to include execution data such as step results and callback
     *        payloads in the history events. Set to true to include data, or false to exclude it for a more compact
     * response. The
     *        default is true.
     * @param ?int $maxItems The maximum number of history events to return per call. You can use Marker to retrieve
     *        additional pages of results. The default is 100 and the maximum allowed is 1000. A value of 0 uses the
     * default.
     * @param ?string $marker If NextMarker was returned from a previous request, use this value to retrieve the next page
     *        of results. Each pagination token expires after 24 hours.
     * @param ?bool $reverseOrder When set to true, returns the history events in reverse chronological order (newest
     *        first). By default, events are returned in chronological order (oldest first).
     */
    public function __construct(
        public readonly ?string $durableExecutionArn = null,
        public readonly ?bool $includeExecutionData = null,
        public readonly ?int $maxItems = null,
        public readonly ?string $marker = null,
        public readonly ?bool $reverseOrder = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDurableExecutionHistoryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DURABLE_EXECUTION_ARN = $m[0];
        self::$SCHEMA_INCLUDE_EXECUTION_DATA = $m[1];
        self::$SCHEMA_MAX_ITEMS = $m[2];
        self::$SCHEMA_MARKER = $m[3];
        self::$SCHEMA_REVERSE_ORDER = $m[4];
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
        return $this->marker;
    }

    /**
     * Create a copy with a pagination token.
     *
     * @param string|array<array-key, mixed>|null $token Token of type `string|null`.
     */
    public function withPaginationToken(string|array|null $token): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MARKER, $token);
    }

    /**
     * Get the pagination page size.
     */
    public function getPaginationPageSize(): ?int
    {
        return $this->maxItems;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MAX_ITEMS, $pageSize);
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
        if (isset($this->durableExecutionArn)) {
            $serializer->serializeString(self::$SCHEMA_DURABLE_EXECUTION_ARN, $this->durableExecutionArn, 0);
        }
        if (isset($this->includeExecutionData)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_EXECUTION_DATA, $this->includeExecutionData, 1);
        }
        if (isset($this->maxItems)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ITEMS, $this->maxItems, 2);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 3);
        }
        if (isset($this->reverseOrder)) {
            $serializer->serializeBoolean(self::$SCHEMA_REVERSE_ORDER, $this->reverseOrder, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->durableExecutionArn,
            1 => $this->includeExecutionData,
            2 => $this->maxItems,
            3 => $this->marker,
            4 => $this->reverseOrder,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->durableExecutionArn,
            $this->includeExecutionData,
            $this->maxItems,
            $this->marker,
            $this->reverseOrder
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
