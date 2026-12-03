<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Statistics about the execution of an export job.
 */
final class ExportStatistics implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ExportStatistics';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PROCESSED_RECORDS_COUNT;
    private static Schema $SCHEMA_EXPORTED_RECORDS_COUNT;

    /**
     * @param ?int $processedRecordsCount The number of records that were processed to generate the final export file.
     * @param ?int $exportedRecordsCount The number of records that were exported to the final export file. This value might
     *        not be available for all export source types
     */
    public function __construct(
        public readonly ?int $processedRecordsCount = null,
        public readonly ?int $exportedRecordsCount = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportStatistics();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PROCESSED_RECORDS_COUNT = $m[0];
        self::$SCHEMA_EXPORTED_RECORDS_COUNT = $m[1];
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
        if (isset($this->processedRecordsCount)) {
            $serializer->serializeInteger(self::$SCHEMA_PROCESSED_RECORDS_COUNT, $this->processedRecordsCount, 0);
        }
        if (isset($this->exportedRecordsCount)) {
            $serializer->serializeInteger(self::$SCHEMA_EXPORTED_RECORDS_COUNT, $this->exportedRecordsCount, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->processedRecordsCount,
            1 => $this->exportedRecordsCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->processedRecordsCount,
            $this->exportedRecordsCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
