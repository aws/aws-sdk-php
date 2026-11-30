<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\SensitiveStringableTrait;
use Smithy\Core\Shape\ShapeType;
use Smithy\Core\Shape\UnionInterface;
use Smithy\Core\Shape\Utils\ArrayShapeSerializer;

/**
 * An object that includes a chunk of the response payload. When the stream has ended, Lambda includes a InvokeComplete
 * object.
 */
abstract readonly class InvokeWithResponseStreamResponseEvent implements UnionInterface, JsonSerializable
{
    use SensitiveStringableTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#InvokeWithResponseStreamResponseEvent';

    abstract public function getMemberIndex(): int;

    abstract public function tag(): string;

    abstract public function value(): mixed;

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeUnion(self::schema(), $this, $idx);
    }

    /**
     * <p>A chunk of the streamed response payload.</p>
     */
    public static function payloadChunk(InvokeResponseStreamUpdate $value): self
    {
        return new InvokeWithResponseStreamResponseEventPayloadChunk($value);
    }

    /**
     * <p>An object that's returned when the stream has ended and all the payload chunks have been returned.</p>
     */
    public static function invokeComplete(InvokeWithResponseStreamCompleteEvent $value): self
    {
        return new InvokeWithResponseStreamResponseEventInvokeComplete($value);
    }

    /**
     * Create an unknown variant for forward-compatibility.
     */
    public static function unknown(string $tag, mixed $value): self
    {
        return new InvokeWithResponseStreamResponseEventUnknown($tag, $value);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::invokeWithResponseStreamResponseEvent();
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }


    /**
     * Create a union variant from a tag and value.
     *
     * @param string $tag The variant name
     * @param mixed $value The variant value
     * @return self
     */
    public static function create(string $tag, mixed $value): self
    {
        return match ($tag) {
            'PayloadChunk' => new InvokeWithResponseStreamResponseEventPayloadChunk($value instanceof InvokeResponseStreamUpdate ? $value : ArrayShapeSerializer::fromArray(InvokeResponseStreamUpdate::class, $value)),
            'InvokeComplete' => new InvokeWithResponseStreamResponseEventInvokeComplete($value instanceof InvokeWithResponseStreamCompleteEvent ? $value : ArrayShapeSerializer::fromArray(InvokeWithResponseStreamCompleteEvent::class, $value)),
            default => new InvokeWithResponseStreamResponseEventUnknown($tag, $value),
        };
    }

    /**
     * Create a known union variant from its schema member index.
     *
     * @param int $index The variant member index
     * @param mixed $value The variant value
     * @return self
     */
    public static function createByIndex(int $index, mixed $value): self
    {
        return match ($index) {
            0 => new InvokeWithResponseStreamResponseEventPayloadChunk($value instanceof InvokeResponseStreamUpdate ? $value : ArrayShapeSerializer::fromArray(InvokeResponseStreamUpdate::class, $value)),
            1 => new InvokeWithResponseStreamResponseEventInvokeComplete($value instanceof InvokeWithResponseStreamCompleteEvent ? $value : ArrayShapeSerializer::fromArray(InvokeWithResponseStreamCompleteEvent::class, $value)),
            default => throw new \InvalidArgumentException('Unknown InvokeWithResponseStreamResponseEvent variant index: ' . $index),
        };
    }
}
