<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ExportSourceType;
use Aws\Services\Sesv2\Shape\JobStatus;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents a request to list all export jobs with filters.
 */
final class ListExportJobsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListExportJobsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_PAGE_SIZE;
    private static Schema $SCHEMA_EXPORT_SOURCE_TYPE;
    private static Schema $SCHEMA_JOB_STATUS;

    public readonly ?ExportSourceType $exportSourceType;
    public readonly ?JobStatus $jobStatus;

    /**
     * @param ?string $nextToken The pagination token returned from a previous call to ListExportJobs to indicate the
     *        position in the list of export jobs.
     * @param ?int $pageSize Maximum number of export jobs to return at once. Use this parameter to paginate results. If
     *        additional export jobs exist beyond the specified limit, the NextToken element is sent in the response. Use
     * the
     *        NextToken value in subsequent calls to ListExportJobs to retrieve additional export jobs.
     * @param ?ExportSourceType $exportSourceType A value used to list export jobs that have a certain ExportSourceType.
     * @param ?JobStatus $jobStatus A value used to list export jobs that have a certain JobStatus.
     */
    public function __construct(
        public readonly ?string $nextToken = null,
        public readonly ?int $pageSize = null,
        ExportSourceType|string|null $exportSourceType = null,
        JobStatus|string|null $jobStatus = null
    ) {
        $this->exportSourceType = $exportSourceType === null || $exportSourceType instanceof ExportSourceType ? $exportSourceType : ExportSourceType::fromValue($exportSourceType);
        $this->jobStatus = $jobStatus === null || $jobStatus instanceof JobStatus ? $jobStatus : JobStatus::fromValue($jobStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listExportJobsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEXT_TOKEN = $m[0];
        self::$SCHEMA_PAGE_SIZE = $m[1];
        self::$SCHEMA_EXPORT_SOURCE_TYPE = $m[2];
        self::$SCHEMA_JOB_STATUS = $m[3];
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
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 0);
        }
        if (isset($this->pageSize)) {
            $serializer->serializeInteger(self::$SCHEMA_PAGE_SIZE, $this->pageSize, 1);
        }
        if (isset($this->exportSourceType)) {
            $serializer->serializeString(self::$SCHEMA_EXPORT_SOURCE_TYPE, $this->exportSourceType->value, 2);
        }
        if (isset($this->jobStatus)) {
            $serializer->serializeString(self::$SCHEMA_JOB_STATUS, $this->jobStatus->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->nextToken,
            1 => $this->pageSize,
            2 => $this->exportSourceType,
            3 => $this->jobStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->nextToken,
            $this->pageSize,
            $this->exportSourceType,
            $this->jobStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
