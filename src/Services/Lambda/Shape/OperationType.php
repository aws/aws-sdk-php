<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class OperationType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#OperationType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function execution(): self
    {
        return self::$known['EXECUTION'] ??= new self('EXECUTION');
    }

    public static function context(): self
    {
        return self::$known['CONTEXT'] ??= new self('CONTEXT');
    }

    public static function step(): self
    {
        return self::$known['STEP'] ??= new self('STEP');
    }

    public static function wait(): self
    {
        return self::$known['WAIT'] ??= new self('WAIT');
    }

    public static function callback(): self
    {
        return self::$known['CALLBACK'] ??= new self('CALLBACK');
    }

    public static function chainedInvoke(): self
    {
        return self::$known['CHAINED_INVOKE'] ??= new self('CHAINED_INVOKE');
    }

    /**
     * Create an instance from a string value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param string $value
     * @return self
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'EXECUTION' => self::$known['EXECUTION'] ??= new self('EXECUTION'),
            'CONTEXT' => self::$known['CONTEXT'] ??= new self('CONTEXT'),
            'STEP' => self::$known['STEP'] ??= new self('STEP'),
            'WAIT' => self::$known['WAIT'] ??= new self('WAIT'),
            'CALLBACK' => self::$known['CALLBACK'] ??= new self('CALLBACK'),
            'CHAINED_INVOKE' => self::$known['CHAINED_INVOKE'] ??= new self('CHAINED_INVOKE'),
            default => new self($value),
        };
    }

    /**
     * Returns all known enum values.
     *
     * @return list<self>
     */
    public static function cases(): array
    {
        return [self::execution(), self::context(), self::step(), self::wait(), self::callback(), self::chainedInvoke()];
    }

    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::operationType();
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
        $serializer->serializeString(self::schema(), $this->value, $idx);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
