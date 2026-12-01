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
 * Represents a request to list resources associated with a specific tenant.
 */
final class ListTenantResourcesRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListTenantResourcesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TENANT_NAME;
    private static Schema $SCHEMA_FILTER;
    private static Schema $SCHEMA_PAGE_SIZE;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param ?string $tenantName The name of the tenant to list resources for.
     * @param array<\Aws\Services\Sesv2\Shape\ListTenantResourcesFilterKey, string>|null $filter
     * @param ?int $pageSize The number of results to show in a single call to ListTenantResources. If the number of results
     *        is larger than the number you specified in this parameter, then the response includes a NextToken element,
     * which you
     *        can use to obtain additional results.
     * @param ?string $nextToken A token returned from a previous call to ListTenantResources to indicate the position in
     *        the list of tenant resources.
     */
    public function __construct(
        public readonly ?string $tenantName = null,
        public readonly ?array $filter = null,
        public readonly ?int $pageSize = null,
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
        $s = Schemas::listTenantResourcesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TENANT_NAME = $m[0];
        self::$SCHEMA_FILTER = $m[1];
        self::$SCHEMA_PAGE_SIZE = $m[2];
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
        if (isset($this->tenantName)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_NAME, $this->tenantName, 0);
        }
        if (isset($this->filter)) {
            $serializer->serializeMap(self::$SCHEMA_FILTER, $this->filter, 1);
        }
        if (isset($this->pageSize)) {
            $serializer->serializeInteger(self::$SCHEMA_PAGE_SIZE, $this->pageSize, 2);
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
            0 => $this->tenantName,
            1 => $this->filter,
            2 => $this->pageSize,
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
            $this->tenantName,
            $this->filter,
            $this->pageSize,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
