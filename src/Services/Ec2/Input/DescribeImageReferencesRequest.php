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

final class DescribeImageReferencesRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeImageReferencesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_IDS;
    private static Schema $SCHEMA_INCLUDE_ALL_RESOURCE_TYPES;
    private static Schema $SCHEMA_RESOURCE_TYPES;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_MAX_RESULTS;

    /**
     * @param list<string>|null $imageIds
     * @param ?bool $includeAllResourceTypes Specifies whether to check all supported Amazon Web Services resource types for
     *        image references. When specified, default values are applied for ResourceTypeOptions. For the default values,
     * see How
     *        AMI reference checks work in the Amazon EC2 User Guide. If you also specify ResourceTypes with
     * ResourceTypeOptions,
     *        your specified values override the default values. Supported resource types: ec2:Instance | ec2:LaunchTemplate
     * |
     *        ssm:Parameter | imagebuilder:ImageRecipe | imagebuilder:ContainerRecipe Either IncludeAllResourceTypes or
     *        ResourceTypes must be specified.
     * @param list<\Aws\Services\Ec2\Shape\ResourceTypeRequest>|null $resourceTypes
     * @param ?string $nextToken The token returned from a previous paginated request. Pagination continues from the end of
     *        the items returned by the previous request.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     */
    public function __construct(
        public readonly ?array $imageIds = null,
        public readonly ?bool $includeAllResourceTypes = null,
        public readonly ?array $resourceTypes = null,
        public readonly ?string $nextToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $maxResults = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeImageReferencesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_IDS = $m[0];
        self::$SCHEMA_INCLUDE_ALL_RESOURCE_TYPES = $m[1];
        self::$SCHEMA_RESOURCE_TYPES = $m[2];
        self::$SCHEMA_NEXT_TOKEN = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_MAX_RESULTS = $m[5];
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
        if (isset($this->imageIds)) {
            $serializer->serializeList(self::$SCHEMA_IMAGE_IDS, $this->imageIds, 0);
        }
        if (isset($this->includeAllResourceTypes)) {
            $serializer->serializeBoolean(self::$SCHEMA_INCLUDE_ALL_RESOURCE_TYPES, $this->includeAllResourceTypes, 1);
        }
        if (isset($this->resourceTypes)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_TYPES, $this->resourceTypes, 2);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageIds,
            1 => $this->includeAllResourceTypes,
            2 => $this->resourceTypes,
            3 => $this->nextToken,
            4 => $this->dryRun,
            5 => $this->maxResults,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageIds,
            $this->includeAllResourceTypes,
            $this->resourceTypes,
            $this->nextToken,
            $this->dryRun,
            $this->maxResults
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
