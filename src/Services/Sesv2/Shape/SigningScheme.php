<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ShapeType;
use Smithy\Core\Shape\UnionInterface;
use Smithy\Core\Shape\Utils\ArrayShapeSerializer;

/**
 * Specifies the signing scheme to apply to messages sent with a configuration set. This is a union type, so you specify
 * exactly one of its members.
 */
abstract readonly class SigningScheme implements UnionInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#SigningScheme';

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
     * <p>Use the default signing behavior. When you select this option, Amazon SES API v2 doesn't add an
            S/MIME
     * signature to messages sent with the configuration set.</p>
     */
    public static function defaultScheme(DefaultSigningScheme $value): self
    {
        return new SigningSchemeDefaultScheme($value);
    }

    /**
     * <p>Sign messages sent with the configuration set using S/MIME. For signing to apply, the
            email identity
     * used to send a message must have an active S/MIME certificate
            association.</p>
     */
    public static function smimeScheme(SmimeSigningScheme $value): self
    {
        return new SigningSchemeSmimeScheme($value);
    }

    /**
     * Create an unknown variant for forward-compatibility.
     */
    public static function unknown(string $tag, mixed $value): self
    {
        return new SigningSchemeUnknown($tag, $value);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::signingScheme();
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
            'DefaultScheme' => new SigningSchemeDefaultScheme($value instanceof DefaultSigningScheme ? $value : ArrayShapeSerializer::fromArray(DefaultSigningScheme::class, $value)),
            'SmimeScheme' => new SigningSchemeSmimeScheme($value instanceof SmimeSigningScheme ? $value : ArrayShapeSerializer::fromArray(SmimeSigningScheme::class, $value)),
            default => new SigningSchemeUnknown($tag, $value),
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
            0 => new SigningSchemeDefaultScheme($value instanceof DefaultSigningScheme ? $value : ArrayShapeSerializer::fromArray(DefaultSigningScheme::class, $value)),
            1 => new SigningSchemeSmimeScheme($value instanceof SmimeSigningScheme ? $value : ArrayShapeSerializer::fromArray(SmimeSigningScheme::class, $value)),
            default => throw new \InvalidArgumentException('Unknown SigningScheme variant index: ' . $index),
        };
    }
}
