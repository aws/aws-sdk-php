<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Limits that are related to concurrency and storage. All file and storage sizes are in bytes.
 */
final class AccountLimit implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#AccountLimit';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOTAL_CODE_SIZE;
    private static Schema $SCHEMA_CODE_SIZE_UNZIPPED;
    private static Schema $SCHEMA_CODE_SIZE_ZIPPED;
    private static Schema $SCHEMA_CONCURRENT_EXECUTIONS;
    private static Schema $SCHEMA_UNRESERVED_CONCURRENT_EXECUTIONS;

    public readonly int $totalCodeSize;
    public readonly int $codeSizeUnzipped;
    public readonly int $codeSizeZipped;
    public readonly int $concurrentExecutions;

    /**
     * @param ?int $totalCodeSize The amount of storage space that you can use for all deployment packages and layer
     *        archives.
     * @param ?int $codeSizeUnzipped The maximum size of a function's deployment package and layers when they're extracted.
     * @param ?int $codeSizeZipped The maximum size of a deployment package when it's uploaded directly to Lambda. Use
     *        Amazon S3 for larger files.
     * @param ?int $concurrentExecutions The maximum number of simultaneous function executions.
     * @param ?int $unreservedConcurrentExecutions The maximum number of simultaneous function executions, minus the
     *        capacity that's reserved for individual functions with PutFunctionConcurrency.
     */
    public function __construct(
        ?int $totalCodeSize = null,
        ?int $codeSizeUnzipped = null,
        ?int $codeSizeZipped = null,
        ?int $concurrentExecutions = null,
        public readonly ?int $unreservedConcurrentExecutions = null
    ) {
        $this->totalCodeSize = $totalCodeSize ?? 0;
        $this->codeSizeUnzipped = $codeSizeUnzipped ?? 0;
        $this->codeSizeZipped = $codeSizeZipped ?? 0;
        $this->concurrentExecutions = $concurrentExecutions ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::accountLimit();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOTAL_CODE_SIZE = $m[0];
        self::$SCHEMA_CODE_SIZE_UNZIPPED = $m[1];
        self::$SCHEMA_CODE_SIZE_ZIPPED = $m[2];
        self::$SCHEMA_CONCURRENT_EXECUTIONS = $m[3];
        self::$SCHEMA_UNRESERVED_CONCURRENT_EXECUTIONS = $m[4];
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
        $serializer->serializeInteger(self::$SCHEMA_TOTAL_CODE_SIZE, $this->totalCodeSize, 0);
        $serializer->serializeInteger(self::$SCHEMA_CODE_SIZE_UNZIPPED, $this->codeSizeUnzipped, 1);
        $serializer->serializeInteger(self::$SCHEMA_CODE_SIZE_ZIPPED, $this->codeSizeZipped, 2);
        $serializer->serializeInteger(self::$SCHEMA_CONCURRENT_EXECUTIONS, $this->concurrentExecutions, 3);
        if (isset($this->unreservedConcurrentExecutions)) {
            $serializer->serializeInteger(self::$SCHEMA_UNRESERVED_CONCURRENT_EXECUTIONS, $this->unreservedConcurrentExecutions, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->totalCodeSize,
            1 => $this->codeSizeUnzipped,
            2 => $this->codeSizeZipped,
            3 => $this->concurrentExecutions,
            4 => $this->unreservedConcurrentExecutions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->totalCodeSize,
            $this->codeSizeUnzipped,
            $this->codeSizeZipped,
            $this->concurrentExecutions,
            $this->unreservedConcurrentExecutions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
