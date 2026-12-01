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

final class GetIpamPrefixListResolverVersionsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetIpamPrefixListResolverVersionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_IPAM_PREFIX_LIST_RESOLVER_VERSIONS;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param ?string $ipamPrefixListResolverId The ID of the IPAM prefix list resolver whose versions you want to retrieve.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<int>|null $ipamPrefixListResolverVersions
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?string $nextToken The token for the next page of results.
     */
    public function __construct(
        public readonly ?string $ipamPrefixListResolverId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $ipamPrefixListResolverVersions = null,
        public readonly ?int $maxResults = null,
        public readonly ?array $filters = null,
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
        $s = Schemas::getIpamPrefixListResolverVersionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_VERSIONS = $m[2];
        self::$SCHEMA_MAX_RESULTS = $m[3];
        self::$SCHEMA_FILTERS = $m[4];
        self::$SCHEMA_NEXT_TOKEN = $m[5];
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
        if (isset($this->ipamPrefixListResolverId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_ID, $this->ipamPrefixListResolverId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->ipamPrefixListResolverVersions)) {
            $serializer->serializeList(self::$SCHEMA_IPAM_PREFIX_LIST_RESOLVER_VERSIONS, $this->ipamPrefixListResolverVersions, 2);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 3);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 4);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPrefixListResolverId,
            1 => $this->dryRun,
            2 => $this->ipamPrefixListResolverVersions,
            3 => $this->maxResults,
            4 => $this->filters,
            5 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamPrefixListResolverId,
            $this->dryRun,
            $this->ipamPrefixListResolverVersions,
            $this->maxResults,
            $this->filters,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
