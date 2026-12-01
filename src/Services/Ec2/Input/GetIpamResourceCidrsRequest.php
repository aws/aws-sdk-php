<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\IpamResourceType;
use Aws\Services\Ec2\Shape\RequestIpamResourceTag;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetIpamResourceCidrsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetIpamResourceCidrsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_SCOPE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_TAG;
    private static Schema $SCHEMA_RESOURCE_OWNER;

    public readonly ?IpamResourceType $resourceType;

    /**
     * @param ?string $ipamScopeId The ID of the scope that the resource is in.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     * @param ?string $nextToken The token for the next page of results.
     * @param ?string $ipamPoolId The ID of the IPAM pool that the resource is in.
     * @param ?string $resourceId The ID of the resource.
     * @param ?IpamResourceType $resourceType The resource type.
     * @param ?RequestIpamResourceTag $resourceTag The resource tag.
     * @param ?string $resourceOwner The ID of the Amazon Web Services account that owns the resource.
     */
    public function __construct(
        public readonly ?string $ipamScopeId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $filters = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null,
        public readonly ?string $ipamPoolId = null,
        public readonly ?string $resourceId = null,
        IpamResourceType|string|null $resourceType = null,
        public readonly ?RequestIpamResourceTag $resourceTag = null,
        public readonly ?string $resourceOwner = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof IpamResourceType ? $resourceType : IpamResourceType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getIpamResourceCidrsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_SCOPE_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_FILTERS = $m[2];
        self::$SCHEMA_MAX_RESULTS = $m[3];
        self::$SCHEMA_NEXT_TOKEN = $m[4];
        self::$SCHEMA_IPAM_POOL_ID = $m[5];
        self::$SCHEMA_RESOURCE_ID = $m[6];
        self::$SCHEMA_RESOURCE_TYPE = $m[7];
        self::$SCHEMA_RESOURCE_TAG = $m[8];
        self::$SCHEMA_RESOURCE_OWNER = $m[9];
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
        if (isset($this->ipamScopeId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_ID, $this->ipamScopeId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 2);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 3);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 4);
        }
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 5);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 6);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 7);
        }
        if (isset($this->resourceTag)) {
            $serializer->serializeStruct(self::$SCHEMA_RESOURCE_TAG, $this->resourceTag, 8);
        }
        if (isset($this->resourceOwner)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER, $this->resourceOwner, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamScopeId,
            1 => $this->dryRun,
            2 => $this->filters,
            3 => $this->maxResults,
            4 => $this->nextToken,
            5 => $this->ipamPoolId,
            6 => $this->resourceId,
            7 => $this->resourceType,
            8 => $this->resourceTag,
            9 => $this->resourceOwner,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamScopeId,
            $this->dryRun,
            $this->filters,
            $this->maxResults,
            $this->nextToken,
            $this->ipamPoolId,
            $this->resourceId,
            $this->resourceType,
            $this->resourceTag,
            $this->resourceOwner
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
