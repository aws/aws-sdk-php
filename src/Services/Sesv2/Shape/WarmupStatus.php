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
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>The warmup status of a dedicated IP.</p>
 */
final class WarmupStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#WarmupStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function inProgress(): self
    {
        return self::$known['IN_PROGRESS'] ??= new self('IN_PROGRESS');
    }

    public static function done(): self
    {
        return self::$known['DONE'] ??= new self('DONE');
    }

    public static function notApplicable(): self
    {
        return self::$known['NOT_APPLICABLE'] ??= new self('NOT_APPLICABLE');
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
            'IN_PROGRESS' => self::$known['IN_PROGRESS'] ??= new self('IN_PROGRESS'),
            'DONE' => self::$known['DONE'] ??= new self('DONE'),
            'NOT_APPLICABLE' => self::$known['NOT_APPLICABLE'] ??= new self('NOT_APPLICABLE'),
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
        return [self::inProgress(), self::done(), self::notApplicable()];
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
        return Schemas::warmupStatus();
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
