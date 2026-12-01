<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ListDurableExecutionsByFunctionRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_DURABLE_EXECUTION_NAME;
    private static Schema $SCHEMA_STATUSES;
    private static Schema $SCHEMA_STARTED_AFTER;
    private static Schema $SCHEMA_STARTED_BEFORE;
    private static Schema $SCHEMA_REVERSE_ORDER;
    private static Schema $SCHEMA_MARKER;
    private static Schema $SCHEMA_MAX_ITEMS;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function. You can specify a function name, a partial ARN,
     *        or a full ARN.
     * @param ?string $qualifier The function version to filter executions by. If you don't specify a qualifier, this
     *        operation returns executions across all versions of the Lambda function.
     * @param ?string $durableExecutionName Filter executions by name. Only executions with names that matches this string
     *        are returned.
     * @param list<\Aws\Services\Lambda\Shape\ExecutionStatus>|null $statuses
     * @param ?float $startedAfter Filter executions that started after this timestamp (ISO 8601 format).
     * @param ?float $startedBefore Filter executions that started before this timestamp (ISO 8601 format).
     * @param ?bool $reverseOrder Set to true to return results in chronological order (oldest first). Default is false.
     * @param ?string $marker Pagination token from a previous request to continue retrieving results.
     * @param ?int $maxItems Maximum number of executions to return (1-1000). Default is 100.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $qualifier = null,
        public readonly ?string $durableExecutionName = null,
        public readonly ?array $statuses = null,
        public readonly ?float $startedAfter = null,
        public readonly ?float $startedBefore = null,
        public readonly ?bool $reverseOrder = null,
        public readonly ?string $marker = null,
        public readonly ?int $maxItems = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listDurableExecutionsByFunctionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_QUALIFIER = $m[1];
        self::$SCHEMA_DURABLE_EXECUTION_NAME = $m[2];
        self::$SCHEMA_STATUSES = $m[3];
        self::$SCHEMA_STARTED_AFTER = $m[4];
        self::$SCHEMA_STARTED_BEFORE = $m[5];
        self::$SCHEMA_REVERSE_ORDER = $m[6];
        self::$SCHEMA_MARKER = $m[7];
        self::$SCHEMA_MAX_ITEMS = $m[8];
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
        if (isset($this->durableExecutionName)) {
            $serializer->serializeString(self::$SCHEMA_DURABLE_EXECUTION_NAME, $this->durableExecutionName, 2);
        }
        if (isset($this->statuses)) {
            $serializer->serializeList(self::$SCHEMA_STATUSES, $this->statuses, 3);
        }
        if (isset($this->startedAfter)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STARTED_AFTER, $this->startedAfter, 4);
        }
        if (isset($this->startedBefore)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STARTED_BEFORE, $this->startedBefore, 5);
        }
        if (isset($this->reverseOrder)) {
            $serializer->serializeBoolean(self::$SCHEMA_REVERSE_ORDER, $this->reverseOrder, 6);
        }
        if (isset($this->marker)) {
            $serializer->serializeString(self::$SCHEMA_MARKER, $this->marker, 7);
        }
        if (isset($this->maxItems)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ITEMS, $this->maxItems, 8);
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
            2 => $this->durableExecutionName,
            3 => $this->statuses,
            4 => $this->startedAfter,
            5 => $this->startedBefore,
            6 => $this->reverseOrder,
            7 => $this->marker,
            8 => $this->maxItems,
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
            $this->durableExecutionName,
            $this->statuses,
            $this->startedAfter,
            $this->startedBefore,
            $this->reverseOrder,
            $this->marker,
            $this->maxItems
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
