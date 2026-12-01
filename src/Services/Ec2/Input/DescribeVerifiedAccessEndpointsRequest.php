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

final class DescribeVerifiedAccessEndpointsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeVerifiedAccessEndpointsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_ENDPOINT_IDS;
    private static Schema $SCHEMA_VERIFIED_ACCESS_INSTANCE_ID;
    private static Schema $SCHEMA_VERIFIED_ACCESS_GROUP_ID;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param list<string>|null $verifiedAccessEndpointIds
     * @param ?string $verifiedAccessInstanceId The ID of the Verified Access instance.
     * @param ?string $verifiedAccessGroupId The ID of the Verified Access group.
     * @param ?int $maxResults The maximum number of results to return with a single call. To retrieve the remaining
     *        results, make another call with the returned nextToken value.
     * @param ?string $nextToken The token for the next page of results.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?array $verifiedAccessEndpointIds = null,
        public readonly ?string $verifiedAccessInstanceId = null,
        public readonly ?string $verifiedAccessGroupId = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null,
        public readonly ?array $filters = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeVerifiedAccessEndpointsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_IDS = $m[0];
        self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID = $m[1];
        self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID = $m[2];
        self::$SCHEMA_MAX_RESULTS = $m[3];
        self::$SCHEMA_NEXT_TOKEN = $m[4];
        self::$SCHEMA_FILTERS = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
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
        if (isset($this->verifiedAccessEndpointIds)) {
            $serializer->serializeList(self::$SCHEMA_VERIFIED_ACCESS_ENDPOINT_IDS, $this->verifiedAccessEndpointIds, 0);
        }
        if (isset($this->verifiedAccessInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID, $this->verifiedAccessInstanceId, 1);
        }
        if (isset($this->verifiedAccessGroupId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_GROUP_ID, $this->verifiedAccessGroupId, 2);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 3);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 4);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessEndpointIds,
            1 => $this->verifiedAccessInstanceId,
            2 => $this->verifiedAccessGroupId,
            3 => $this->maxResults,
            4 => $this->nextToken,
            5 => $this->filters,
            6 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessEndpointIds,
            $this->verifiedAccessInstanceId,
            $this->verifiedAccessGroupId,
            $this->maxResults,
            $this->nextToken,
            $this->filters,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
