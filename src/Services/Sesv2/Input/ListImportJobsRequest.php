<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ImportDestinationType;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to list all of the import jobs for a data destination within the specified maximum number of
 * import jobs.
 */
final class ListImportJobsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListImportJobsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMPORT_DESTINATION_TYPE;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_PAGE_SIZE;

    public readonly ?ImportDestinationType $importDestinationType;

    /**
     * @param ?ImportDestinationType $importDestinationType The destination of the import job, which can be used to list
     *        import jobs that have a certain ImportDestinationType.
     * @param ?string $nextToken A string token indicating that there might be additional import jobs available to be
     *        listed. Copy this token to a subsequent call to ListImportJobs with the same parameters to retrieve the next
     * page of
     *        import jobs.
     * @param ?int $pageSize Maximum number of import jobs to return at once. Use this parameter to paginate results. If
     *        additional import jobs exist beyond the specified limit, the NextToken element is sent in the response. Use
     * the
     *        NextToken value in subsequent requests to retrieve additional addresses.
     */
    public function __construct(
        ImportDestinationType|string|null $importDestinationType = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $pageSize = null
    ) {
        $this->importDestinationType = $importDestinationType === null || $importDestinationType instanceof ImportDestinationType ? $importDestinationType : ImportDestinationType::fromValue($importDestinationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listImportJobsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMPORT_DESTINATION_TYPE = $m[0];
        self::$SCHEMA_NEXT_TOKEN = $m[1];
        self::$SCHEMA_PAGE_SIZE = $m[2];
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
        if (isset($this->importDestinationType)) {
            $serializer->serializeString(self::$SCHEMA_IMPORT_DESTINATION_TYPE, $this->importDestinationType->value, 0);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 1);
        }
        if (isset($this->pageSize)) {
            $serializer->serializeInteger(self::$SCHEMA_PAGE_SIZE, $this->pageSize, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->importDestinationType,
            1 => $this->nextToken,
            2 => $this->pageSize,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->importDestinationType,
            $this->nextToken,
            $this->pageSize
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
