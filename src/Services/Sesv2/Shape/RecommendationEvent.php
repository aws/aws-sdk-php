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
 * An event in the history of a recommendation.
 */
final class RecommendationEvent implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#RecommendationEvent';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EVENT_ID;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_TIMESTAMP;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_METADATA;

    public readonly ?RecommendationEventType $type;

    /**
     * @param ?string $eventId The ID of the event.
     * @param ?RecommendationEventType $type The type of the event: EVIDENCE, ACTION, or OUTCOME.
     * @param ?float $timestamp The time when the event occurred.
     * @param ?string $description A sentence that describes the event.
     * @param array<string, list<string>>|null $metadata
     */
    public function __construct(
        public readonly ?string $eventId = null,
        RecommendationEventType|string|null $type = null,
        public readonly ?float $timestamp = null,
        public readonly ?string $description = null,
        public readonly ?array $metadata = null
    ) {
        $this->type = $type === null || $type instanceof RecommendationEventType ? $type : RecommendationEventType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::recommendationEvent();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EVENT_ID = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_TIMESTAMP = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_METADATA = $m[4];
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
        if (isset($this->eventId)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_ID, $this->eventId, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 1);
        }
        if (isset($this->timestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TIMESTAMP, $this->timestamp, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->metadata)) {
            $serializer->serializeMap(self::$SCHEMA_METADATA, $this->metadata, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->eventId,
            1 => $this->type,
            2 => $this->timestamp,
            3 => $this->description,
            4 => $this->metadata,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->eventId,
            $this->type,
            $this->timestamp,
            $this->description,
            $this->metadata
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
