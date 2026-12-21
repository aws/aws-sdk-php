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
 * One problem that lowers a vital.
 */
final class HealthIssue implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#HealthIssue';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TITLE;
    private static Schema $SCHEMA_POINTS;
    private static Schema $SCHEMA_RECOMMENDATION_IDS;

    /**
     * @param ?string $title The problem, in one line.
     * @param ?int $points The number of points this issue deducts from the vital's score.
     * @param list<string>|null $recommendationIds
     */
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?int $points = null,
        public readonly ?array $recommendationIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::healthIssue();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TITLE = $m[0];
        self::$SCHEMA_POINTS = $m[1];
        self::$SCHEMA_RECOMMENDATION_IDS = $m[2];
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
        if (isset($this->title)) {
            $serializer->serializeString(self::$SCHEMA_TITLE, $this->title, 0);
        }
        if (isset($this->points)) {
            $serializer->serializeInteger(self::$SCHEMA_POINTS, $this->points, 1);
        }
        if (isset($this->recommendationIds)) {
            $serializer->serializeList(self::$SCHEMA_RECOMMENDATION_IDS, $this->recommendationIds, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->title,
            1 => $this->points,
            2 => $this->recommendationIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->title,
            $this->points,
            $this->recommendationIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
