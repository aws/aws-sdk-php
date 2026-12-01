<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ListEventSourceMappingsResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ListEventSourceMappingsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEXT_MARKER;
    private static Schema $SCHEMA_EVENT_SOURCE_MAPPINGS;

    /**
     * @param ?string $nextMarker A pagination token that's returned when the response doesn't contain all event source
     *        mappings.
     * @param list<\Aws\Services\Lambda\Output\EventSourceMappingConfiguration>|null $eventSourceMappings
     */
    public function __construct(
        public readonly ?string $nextMarker = null,
        public readonly ?array $eventSourceMappings = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listEventSourceMappingsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEXT_MARKER = $m[0];
        self::$SCHEMA_EVENT_SOURCE_MAPPINGS = $m[1];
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
        if (isset($this->nextMarker)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_MARKER, $this->nextMarker, 0);
        }
        if (isset($this->eventSourceMappings)) {
            $serializer->serializeList(self::$SCHEMA_EVENT_SOURCE_MAPPINGS, $this->eventSourceMappings, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->nextMarker,
            1 => $this->eventSourceMappings,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->nextMarker,
            $this->eventSourceMappings
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
