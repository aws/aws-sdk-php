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

final class ListFunctionVersionsByCapacityProviderRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_NAME;
    private static Schema $SCHEMA_MARKER;
    private static Schema $SCHEMA_MAX_ITEMS;

    /**
     * @param ?string $capacityProviderName The name of the capacity provider to list function versions for.
     * @param ?string $marker Specify the pagination token that's returned by a previous request to retrieve the next page
     *        of results.
     * @param ?int $maxItems The maximum number of function versions to return in the response.
     */
    public function __construct(
        public readonly ?string $capacityProviderName = null,
        public readonly ?string $marker = null,
        public readonly ?int $maxItems = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listFunctionVersionsByCapacityProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_PROVIDER_NAME = $m[0];
        self::$SCHEMA_MARKER = $m[1];
        self::$SCHEMA_MAX_ITEMS = $m[2];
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
        if (isset($this->capacityProviderName)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_PROVIDER_NAME, $this->capacityProviderName, 0);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 1);
        }
        if (isset($this->maxItems)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ITEMS, $this->maxItems, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityProviderName,
            1 => $this->marker,
            2 => $this->maxItems,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityProviderName,
            $this->marker,
            $this->maxItems
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
