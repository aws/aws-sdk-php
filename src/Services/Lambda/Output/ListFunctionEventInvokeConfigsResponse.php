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
final class ListFunctionEventInvokeConfigsResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ListFunctionEventInvokeConfigsResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_EVENT_INVOKE_CONFIGS;
    private static Schema $SCHEMA_NEXT_MARKER;

    /**
     * @param list<\Aws\Services\Lambda\Output\FunctionEventInvokeConfig>|null $functionEventInvokeConfigs
     * @param ?string $nextMarker The pagination token that's included if more results are available.
     */
    public function __construct(
        public readonly ?array $functionEventInvokeConfigs = null,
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
        $s = Schemas::listFunctionEventInvokeConfigsResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_EVENT_INVOKE_CONFIGS = $m[0];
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
        if (isset($this->functionEventInvokeConfigs)) {
            $serializer->serializeList(self::$SCHEMA_FUNCTION_EVENT_INVOKE_CONFIGS, $this->functionEventInvokeConfigs, 0);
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
            0 => $this->functionEventInvokeConfigs,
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
            $this->functionEventInvokeConfigs,
            $this->nextMarker
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
