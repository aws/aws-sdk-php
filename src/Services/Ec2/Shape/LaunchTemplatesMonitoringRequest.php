<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes the monitoring for the instance.
 */
final class LaunchTemplatesMonitoringRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplatesMonitoringRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENABLED;
    private static Schema $SCHEMA_METRIC_CATEGORY_IDS;

    /**
     * @param ?bool $enabled Specify true to enable detailed monitoring. Otherwise, basic monitoring is enabled.
     * @param list<string>|null $metricCategoryIds
     */
    public function __construct(
        public readonly ?bool $enabled = null,
        public readonly ?array $metricCategoryIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchTemplatesMonitoringRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENABLED = $m[0];
        self::$SCHEMA_METRIC_CATEGORY_IDS = $m[1];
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
        if (isset($this->enabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLED, $this->enabled, 0);
        }
        if (isset($this->metricCategoryIds)) {
            $serializer->serializeList(self::$SCHEMA_METRIC_CATEGORY_IDS, $this->metricCategoryIds, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enabled,
            1 => $this->metricCategoryIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enabled,
            $this->metricCategoryIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
