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

final class DescribeImagesRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeImagesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EXECUTABLE_USERS;
    private static Schema $SCHEMA_IMAGE_IDS;
    private static Schema $SCHEMA_OWNERS;
    private static Schema $SCHEMA_INCLUDE_DEPRECATED;
    private static Schema $SCHEMA_INCLUDE_DISABLED;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;

    /**
     * @param list<string>|null $executableUsers
     * @param list<string>|null $imageIds
     * @param list<string>|null $owners
     * @param ?bool $includeDeprecated Specifies whether to include deprecated AMIs. Default: No deprecated AMIs are
     *        included in the response. If you are the AMI owner, all deprecated AMIs appear in the response regardless of
     * what you
     *        specify for this parameter.
     * @param ?bool $includeDisabled Specifies whether to include disabled AMIs. Default: No disabled AMIs are included in
     *        the response.
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     * @param ?string $nextToken The token returned from a previous paginated request. Pagination continues from the end of
     *        the items returned by the previous request.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     */
    public function __construct(
        public readonly ?array $executableUsers = null,
        public readonly ?array $imageIds = null,
        public readonly ?array $owners = null,
        public readonly ?bool $includeDeprecated = null,
        public readonly ?bool $includeDisabled = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null,
        public readonly ?bool $dryRun = null,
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
        $s = Schemas::describeImagesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EXECUTABLE_USERS = $m[0];
        self::$SCHEMA_IMAGE_IDS = $m[1];
        self::$SCHEMA_OWNERS = $m[2];
        self::$SCHEMA_INCLUDE_DEPRECATED = $m[3];
        self::$SCHEMA_INCLUDE_DISABLED = $m[4];
        self::$SCHEMA_MAX_RESULTS = $m[5];
        self::$SCHEMA_NEXT_TOKEN = $m[6];
        self::$SCHEMA_DRY_RUN = $m[7];
        self::$SCHEMA_FILTERS = $m[8];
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
        if (isset($this->executableUsers)) {
            $serializer->serializeList(self::$SCHEMA_EXECUTABLE_USERS, $this->executableUsers, 0);
        }
        if (isset($this->imageIds)) {
            $serializer->serializeList(self::$SCHEMA_IMAGE_IDS, $this->imageIds, 1);
        }
        if (isset($this->owners)) {
            $serializer->serializeList(self::$SCHEMA_OWNERS, $this->owners, 2);
        }
        if (isset($this->includeDeprecated)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_DEPRECATED, $this->includeDeprecated, 3);
        }
        if (isset($this->includeDisabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_DISABLED, $this->includeDisabled, 4);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 5);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 6);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 7);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->executableUsers,
            1 => $this->imageIds,
            2 => $this->owners,
            3 => $this->includeDeprecated,
            4 => $this->includeDisabled,
            5 => $this->maxResults,
            6 => $this->nextToken,
            7 => $this->dryRun,
            8 => $this->filters,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->executableUsers,
            $this->imageIds,
            $this->owners,
            $this->includeDeprecated,
            $this->includeDisabled,
            $this->maxResults,
            $this->nextToken,
            $this->dryRun,
            $this->filters
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
