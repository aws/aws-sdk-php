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
 * A request to obtain a list of email destinations that are on the suppression list for your account or for a specific
 * tenant.
 */
final class ListSuppressedDestinationsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListSuppressedDestinationsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TENANT_NAME;
    private static Schema $SCHEMA_REASONS;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_PAGE_SIZE;

    /**
     * @param ?string $tenantName The name of the tenant whose suppression list you want to retrieve. If you omit this
     *        parameter, the operation targets the account-level suppression list.
     * @param list<\Aws\Services\Sesv2\Shape\SuppressionListReason>|null $reasons
     * @param ?float $startDate Used to filter the list of suppressed email destinations so that it only includes addresses
     *        that were added to the list after a specific date.
     * @param ?float $endDate Used to filter the list of suppressed email destinations so that it only includes addresses
     *        that were added to the list before a specific date.
     * @param ?string $nextToken A token returned from a previous call to ListSuppressedDestinations to indicate the
     *        position in the list of suppressed email addresses.
     * @param ?int $pageSize The number of results to show in a single call to ListSuppressedDestinations. If the number of
     *        results is larger than the number you specified in this parameter, then the response includes a NextToken
     * element,
     *        which you can use to obtain additional results.
     */
    public function __construct(
        public readonly ?string $tenantName = null,
        public readonly ?array $reasons = null,
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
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
        $s = Schemas::listSuppressedDestinationsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TENANT_NAME = $m[0];
        self::$SCHEMA_REASONS = $m[1];
        self::$SCHEMA_START_DATE = $m[2];
        self::$SCHEMA_END_DATE = $m[3];
        self::$SCHEMA_NEXT_TOKEN = $m[4];
        self::$SCHEMA_PAGE_SIZE = $m[5];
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
        if (isset($this->reasons)) {
            $serializer->serializeList(self::$SCHEMA_REASONS, $this->reasons, 1);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 2);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 3);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 4);
        }
        if (isset($this->pageSize)) {
            $serializer->serializeInteger(self::$SCHEMA_PAGE_SIZE, $this->pageSize, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tenantName,
            1 => $this->reasons,
            2 => $this->startDate,
            3 => $this->endDate,
            4 => $this->nextToken,
            5 => $this->pageSize,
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
            $this->reasons,
            $this->startDate,
            $this->endDate,
            $this->nextToken,
            $this->pageSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
