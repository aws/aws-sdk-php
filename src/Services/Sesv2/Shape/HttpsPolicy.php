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
 * <p>The https policy to use for tracking open and click events. If the value is OPTIONAL or HttpsPolicy is not
       
 * specified, the open trackers use HTTP and click tracker use the original protocol of the link.
        If the value
 * is REQUIRE, both open and click tracker uses HTTPS and if the value is REQUIRE_OPEN_ONLY
            open tracker
 * uses HTTPS and link tracker is same as original protocol of the link.
        </p>
 */
final class HttpsPolicy implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#HttpsPolicy';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function require(): self
    {
        return self::$known['REQUIRE'] ??= new self('REQUIRE');
    }

    public static function requireOpenOnly(): self
    {
        return self::$known['REQUIRE_OPEN_ONLY'] ??= new self('REQUIRE_OPEN_ONLY');
    }

    public static function optional(): self
    {
        return self::$known['OPTIONAL'] ??= new self('OPTIONAL');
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
            'REQUIRE' => self::$known['REQUIRE'] ??= new self('REQUIRE'),
            'REQUIRE_OPEN_ONLY' => self::$known['REQUIRE_OPEN_ONLY'] ??= new self('REQUIRE_OPEN_ONLY'),
            'OPTIONAL' => self::$known['OPTIONAL'] ??= new self('OPTIONAL'),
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
        return [self::require(), self::requireOpenOnly(), self::optional()];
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
        return Schemas::httpsPolicy();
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
