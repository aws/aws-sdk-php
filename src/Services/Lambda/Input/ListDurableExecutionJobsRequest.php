<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\DurableExecutionJobType;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ListDurableExecutionJobsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ListDurableExecutionJobsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_JOB_STATUSES;
    private static Schema $SCHEMA_JOB_TYPE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_MARKER;
    private static Schema $SCHEMA_MAX_ITEMS;

    public readonly ?DurableExecutionJobType $jobType;

    /**
     * @param ?string $functionName The name or ARN of the Lambda durable function. You can specify the function in one of
     *        the following formats: Function name, such as my-function or my-function:1 with a version. Function ARN, such
     * as
     *        arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN, such as
     * 123456789012:function:my-function.
     *        You can append a version number or $LATEST to any of the formats. For a function that uses Lambda Managed
     * Instances,
     *        you can also append $LATEST.PUBLISHED. You can't specify an alias. The length constraint applies only to the
     * full
     *        ARN. If you specify only the function name, it is limited to 64 characters in length.
     * @param ?string $qualifier Return only the jobs that you started for this function version. Specify a version number
     *        or $LATEST. For a function that uses Lambda Managed Instances, you can also specify $LATEST.PUBLISHED. You
     * can't
     *        specify an alias. If you also specify a version in FunctionName, the two values must match.
     * @param list<\Aws\Services\Lambda\Shape\DurableExecutionJobStatus>|null $jobStatuses
     * @param ?DurableExecutionJobType $jobType Return only the jobs of this type.
     * @param ?bool $dryRun Specifies whether to return only dry-run jobs (true) or only jobs that stop executions (false).
     *        If you don't specify this parameter, the response includes both.
     * @param ?string $marker Specify the pagination token that's returned by a previous request to retrieve the next page
     *        of results. Use the same FunctionName, Qualifier, and filters as the previous request. A pagination token
     * expires
     *        after 24 hours.
     * @param ?int $maxItems The maximum number of jobs to return (1-1000). The default is 100.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $qualifier = null,
        public readonly ?array $jobStatuses = null,
        DurableExecutionJobType|string|null $jobType = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $marker = null,
        public readonly ?int $maxItems = null
    ) {
        $this->jobType = $jobType === null || $jobType instanceof DurableExecutionJobType ? $jobType : DurableExecutionJobType::fromValue($jobType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listDurableExecutionJobsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_QUALIFIER = $m[1];
        self::$SCHEMA_JOB_STATUSES = $m[2];
        self::$SCHEMA_JOB_TYPE = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_MARKER = $m[5];
        self::$SCHEMA_MAX_ITEMS = $m[6];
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
        return $this->marker;
    }

    /**
     * Create a copy with a pagination token.
     *
     * @param string|array<array-key, mixed>|null $token Token of type `string|null`.
     */
    public function withPaginationToken(string|array|null $token): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MARKER, $token);
    }

    /**
     * Get the pagination page size.
     */
    public function getPaginationPageSize(): ?int
    {
        return $this->maxItems;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MAX_ITEMS, $pageSize);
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
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 0);
        }
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 1);
        }
        if (isset($this->jobStatuses)) {
            $serializer->serializeList(self::$SCHEMA_JOB_STATUSES, $this->jobStatuses, 2);
        }
        if (isset($this->jobType)) {
            $serializer->serializeString(self::$SCHEMA_JOB_TYPE, $this->jobType->value, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 5);
        }
        if (isset($this->maxItems)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ITEMS, $this->maxItems, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->qualifier,
            2 => $this->jobStatuses,
            3 => $this->jobType,
            4 => $this->dryRun,
            5 => $this->marker,
            6 => $this->maxItems,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->functionName,
            $this->qualifier,
            $this->jobStatuses,
            $this->jobType,
            $this->dryRun,
            $this->marker,
            $this->maxItems
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
