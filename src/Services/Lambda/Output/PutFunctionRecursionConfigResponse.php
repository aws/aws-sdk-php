<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\RecursiveLoop;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class PutFunctionRecursionConfigResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PutFunctionRecursionConfigResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RECURSIVE_LOOP;

    public readonly ?RecursiveLoop $recursiveLoop;

    /**
     * @param ?RecursiveLoop $recursiveLoop The status of your function's recursive loop detection configuration. When this
     *        value is set to Allowand Lambda detects your function being invoked as part of a recursive loop, it doesn't
     * take any
     *        action. When this value is set to Terminate and Lambda detects your function being invoked as part of a
     * recursive
     *        loop, it stops your function being invoked and notifies you.
     */
    public function __construct(
        RecursiveLoop|string|null $recursiveLoop = null
    ) {
        $this->recursiveLoop = $recursiveLoop === null || $recursiveLoop instanceof RecursiveLoop ? $recursiveLoop : RecursiveLoop::fromValue($recursiveLoop);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putFunctionRecursionConfigResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RECURSIVE_LOOP = $m[0];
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
        if (isset($this->recursiveLoop)) {
            $serializer->serializeString(self::$SCHEMA_RECURSIVE_LOOP, $this->recursiveLoop->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->recursiveLoop,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->recursiveLoop
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
