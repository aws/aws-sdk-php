<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * The response from the GetDurableExecutionState operation, containing the current execution state for replay.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetDurableExecutionStateResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#GetDurableExecutionStateResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPERATIONS;
    private static Schema $SCHEMA_NEXT_MARKER;

    /**
     * @param list<\Aws\Services\Lambda\Shape\Operation>|null $operations
     * @param ?string $nextMarker If present, indicates that more operations are available. Use this value as the Marker
     *        parameter in a subsequent request to retrieve the next page of results.
     */
    public function __construct(
        public readonly ?array $operations = null,
        public readonly ?string $nextMarker = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDurableExecutionStateResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPERATIONS = $m[0];
        self::$SCHEMA_NEXT_MARKER = $m[1];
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
        if (isset($this->operations)) {
            $serializer->serializeList(self::$SCHEMA_OPERATIONS, $this->operations, 0);
        }
        if (isset($this->nextMarker)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_MARKER, $this->nextMarker, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->operations,
            1 => $this->nextMarker,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->operations,
            $this->nextMarker
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
