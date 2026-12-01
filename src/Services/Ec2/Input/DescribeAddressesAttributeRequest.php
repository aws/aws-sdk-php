<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AddressAttributeName;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DescribeAddressesAttributeRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeAddressesAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_IDS;
    private static Schema $SCHEMA_ATTRIBUTE;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?AddressAttributeName $attribute;

    /**
     * @param list<string>|null $allocationIds
     * @param ?AddressAttributeName $attribute The attribute of the IP address.
     * @param ?string $nextToken The token for the next page of results.
     * @param ?int $maxResults The maximum number of results to return with a single call. To retrieve the remaining
     *        results, make another call with the returned nextToken value.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?array $allocationIds = null,
        AddressAttributeName|string|null $attribute = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $maxResults = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->attribute = $attribute === null || $attribute instanceof AddressAttributeName ? $attribute : AddressAttributeName::fromValue($attribute);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeAddressesAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_IDS = $m[0];
        self::$SCHEMA_ATTRIBUTE = $m[1];
        self::$SCHEMA_NEXT_TOKEN = $m[2];
        self::$SCHEMA_MAX_RESULTS = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->allocationIds)) {
            $serializer->serializeList(self::$SCHEMA_ALLOCATION_IDS, $this->allocationIds, 0);
        }
        if (isset($this->attribute)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE, $this->attribute->value, 1);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 2);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationIds,
            1 => $this->attribute,
            2 => $this->nextToken,
            3 => $this->maxResults,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allocationIds,
            $this->attribute,
            $this->nextToken,
            $this->maxResults,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
