<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ListContactsFilter;
use JsonSerializable;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ListContactsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface,
    JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListContactsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTACT_LIST_NAME;
    private static Schema $SCHEMA_FILTER;
    private static Schema $SCHEMA_PAGE_SIZE;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_ATTRIBUTES_TO_GET;

    /**
     * @param ?string $contactListName The name of the contact list.
     * @param ?ListContactsFilter $filter A filter that can be applied to a list of contacts.
     * @param ?int $pageSize The number of contacts that may be returned at once, which is dependent on if there are more or
     *        less contacts than the value of the PageSize. Use this parameter to paginate results. If additional contacts
     * exist
     *        beyond the specified limit, the NextToken element is sent in the response. Use the NextToken value in
     * subsequent
     *        requests to retrieve additional contacts.
     * @param ?string $nextToken A string token indicating that there might be additional contacts available to be listed.
     *        Use the token provided in the Response to use in the subsequent call to ListContacts with the same parameters
     * to
     *        retrieve the next page of contacts.
     * @param list<string>|null $attributesToGet
     */
    public function __construct(
        public readonly ?string $contactListName = null,
        public readonly ?ListContactsFilter $filter = null,
        public readonly ?int $pageSize = null,
        public readonly ?string $nextToken = null,
        public readonly ?array $attributesToGet = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listContactsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTACT_LIST_NAME = $m[0];
        self::$SCHEMA_FILTER = $m[1];
        self::$SCHEMA_PAGE_SIZE = $m[2];
        self::$SCHEMA_NEXT_TOKEN = $m[3];
        self::$SCHEMA_ATTRIBUTES_TO_GET = $m[4];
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
        if (isset($this->contactListName)) {
            $serializer->serializeString(self::$SCHEMA_CONTACT_LIST_NAME, $this->contactListName, 0);
        }
        if (isset($this->filter)) {
            $serializer->serializeStruct(self::$SCHEMA_FILTER, $this->filter, 1);
        }
        if (isset($this->pageSize)) {
            $serializer->serializeInteger(self::$SCHEMA_PAGE_SIZE, $this->pageSize, 2);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 3);
        }
        if (isset($this->attributesToGet)) {
            $serializer->serializeList(self::$SCHEMA_ATTRIBUTES_TO_GET, $this->attributesToGet, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->contactListName,
            1 => $this->filter,
            2 => $this->pageSize,
            3 => $this->nextToken,
            4 => $this->attributesToGet,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->contactListName,
            $this->filter,
            $this->pageSize,
            $this->nextToken,
            $this->attributesToGet
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
