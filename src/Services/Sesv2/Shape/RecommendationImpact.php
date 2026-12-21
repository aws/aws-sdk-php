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

final class RecommendationImpact implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#RecommendationImpact';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function low(): self
    {
        return self::$known['LOW'] ??= new self('LOW');
    }

    public static function high(): self
    {
        return self::$known['HIGH'] ??= new self('HIGH');
    }

    public static function none(): self
    {
        return self::$known['NONE'] ??= new self('NONE');
    }

    public static function medium(): self
    {
        return self::$known['MEDIUM'] ??= new self('MEDIUM');
    }

    public static function critical(): self
    {
        return self::$known['CRITICAL'] ??= new self('CRITICAL');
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
            'LOW' => self::$known['LOW'] ??= new self('LOW'),
            'HIGH' => self::$known['HIGH'] ??= new self('HIGH'),
            'NONE' => self::$known['NONE'] ??= new self('NONE'),
            'MEDIUM' => self::$known['MEDIUM'] ??= new self('MEDIUM'),
            'CRITICAL' => self::$known['CRITICAL'] ??= new self('CRITICAL'),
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
        return [self::low(), self::high(), self::none(), self::medium(), self::critical()];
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
        return Schemas::recommendationImpact();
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
