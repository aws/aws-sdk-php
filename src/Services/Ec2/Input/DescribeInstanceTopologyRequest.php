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

final class DescribeInstanceTopologyRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeInstanceTopologyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_INSTANCE_IDS;
    private static Schema $SCHEMA_GROUP_NAMES;
    private static Schema $SCHEMA_FILTERS;

    /**
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $nextToken The token returned from a previous paginated request. Pagination continues from the end of
     *        the items returned by the previous request.
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination. You can't specify
     * this
     *        parameter and the instance IDs parameter in the same request. Default: 20
     * @param list<string>|null $instanceIds
     * @param list<string>|null $groupNames
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     */
    public function __construct(
        public readonly ?bool $dryRun = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $maxResults = null,
        public readonly ?array $instanceIds = null,
        public readonly ?array $groupNames = null,
        public readonly ?array $filters = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeInstanceTopologyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_NEXT_TOKEN = $m[1];
        self::$SCHEMA_MAX_RESULTS = $m[2];
        self::$SCHEMA_INSTANCE_IDS = $m[3];
        self::$SCHEMA_GROUP_NAMES = $m[4];
        self::$SCHEMA_FILTERS = $m[5];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 1);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 2);
        }
        if (isset($this->instanceIds)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_IDS, $this->instanceIds, 3);
        }
        if (isset($this->groupNames)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_NAMES, $this->groupNames, 4);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dryRun,
            1 => $this->nextToken,
            2 => $this->maxResults,
            3 => $this->instanceIds,
            4 => $this->groupNames,
            5 => $this->filters,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dryRun,
            $this->nextToken,
            $this->maxResults,
            $this->instanceIds,
            $this->groupNames,
            $this->filters
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
