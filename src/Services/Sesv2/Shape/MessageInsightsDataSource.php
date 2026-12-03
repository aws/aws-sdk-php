<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * An object that contains filters applied when performing the Message Insights export.
 */
final class MessageInsightsDataSource implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#MessageInsightsDataSource';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_INCLUDE;
    private static Schema $SCHEMA_EXCLUDE;
    private static Schema $SCHEMA_MAX_RESULTS;

    /**
     * @param ?float $startDate Represents the start date for the export interval as a timestamp. The start date is
     *        inclusive.
     * @param ?float $endDate Represents the end date for the export interval as a timestamp. The end date is inclusive.
     * @param ?MessageInsightsFilters $include Filters for results to be included in the export file.
     * @param ?MessageInsightsFilters $exclude Filters for results to be excluded from the export file.
     * @param ?int $maxResults The maximum number of results. If you don't specify MaxResults, the export returns a maximum
     *        of 1,000 results.
     */
    public function __construct(
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        public readonly ?MessageInsightsFilters $include = null,
        public readonly ?MessageInsightsFilters $exclude = null,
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
        $s = Schemas::messageInsightsDataSource();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_START_DATE = $m[0];
        self::$SCHEMA_END_DATE = $m[1];
        self::$SCHEMA_INCLUDE = $m[2];
        self::$SCHEMA_EXCLUDE = $m[3];
        self::$SCHEMA_MAX_RESULTS = $m[4];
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
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 0);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 1);
        }
        if (isset($this->include)) {
            $serializer->serializeStruct(self::$SCHEMA_INCLUDE, $this->include, 2);
        }
        if (isset($this->exclude)) {
            $serializer->serializeStruct(self::$SCHEMA_EXCLUDE, $this->exclude, 3);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->startDate,
            1 => $this->endDate,
            2 => $this->include,
            3 => $this->exclude,
            4 => $this->maxResults,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->startDate,
            $this->endDate,
            $this->include,
            $this->exclude,
            $this->maxResults
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
