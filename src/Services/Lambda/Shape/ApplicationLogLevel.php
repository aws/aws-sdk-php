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

final class ApplicationLogLevel implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#ApplicationLogLevel';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function trace(): self
    {
        return self::$known['TRACE'] ??= new self('TRACE');
    }

    public static function debug(): self
    {
        return self::$known['DEBUG'] ??= new self('DEBUG');
    }

    public static function info(): self
    {
        return self::$known['INFO'] ??= new self('INFO');
    }

    public static function warn(): self
    {
        return self::$known['WARN'] ??= new self('WARN');
    }

    public static function error(): self
    {
        return self::$known['ERROR'] ??= new self('ERROR');
    }

    public static function fatal(): self
    {
        return self::$known['FATAL'] ??= new self('FATAL');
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
            'TRACE' => self::$known['TRACE'] ??= new self('TRACE'),
            'DEBUG' => self::$known['DEBUG'] ??= new self('DEBUG'),
            'INFO' => self::$known['INFO'] ??= new self('INFO'),
            'WARN' => self::$known['WARN'] ??= new self('WARN'),
            'ERROR' => self::$known['ERROR'] ??= new self('ERROR'),
            'FATAL' => self::$known['FATAL'] ??= new self('FATAL'),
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
        return [self::trace(), self::debug(), self::info(), self::warn(), self::error(), self::fatal()];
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
        return Schemas::applicationLogLevel();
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
