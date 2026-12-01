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
 * An object that contains details about the data source of the export job. It can only contain one of MetricsDataSource
 * or MessageInsightsDataSource object.
 */
final class ExportDataSource implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ExportDataSource';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_METRICS_DATA_SOURCE;
    private static Schema $SCHEMA_MESSAGE_INSIGHTS_DATA_SOURCE;

    public function __construct(
        public readonly ?MetricsDataSource $metricsDataSource = null,
        public readonly ?MessageInsightsDataSource $messageInsightsDataSource = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportDataSource();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_METRICS_DATA_SOURCE = $m[0];
        self::$SCHEMA_MESSAGE_INSIGHTS_DATA_SOURCE = $m[1];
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
        if (isset($this->metricsDataSource)) {
            $serializer->serializeStruct(self::$SCHEMA_METRICS_DATA_SOURCE, $this->metricsDataSource, 0);
        }
        if (isset($this->messageInsightsDataSource)) {
            $serializer->serializeStruct(self::$SCHEMA_MESSAGE_INSIGHTS_DATA_SOURCE, $this->messageInsightsDataSource, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->metricsDataSource,
            1 => $this->messageInsightsDataSource,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->metricsDataSource,
            $this->messageInsightsDataSource
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
