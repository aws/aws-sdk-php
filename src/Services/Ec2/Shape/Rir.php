<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>The Regional Internet Registry (RIR).</p>
 */
final class Rir implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#Rir';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function ripe(): self
    {
        return self::$known['ripe'] ??= new self('ripe');
    }

    public static function apnic(): self
    {
        return self::$known['apnic'] ??= new self('apnic');
    }

    public static function arin(): self
    {
        return self::$known['arin'] ??= new self('arin');
    }

    public static function lacnic(): self
    {
        return self::$known['lacnic'] ??= new self('lacnic');
    }

    public static function nicbr(): self
    {
        return self::$known['nicbr'] ??= new self('nicbr');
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
            'ripe' => self::$known['ripe'] ??= new self('ripe'),
            'apnic' => self::$known['apnic'] ??= new self('apnic'),
            'arin' => self::$known['arin'] ??= new self('arin'),
            'lacnic' => self::$known['lacnic'] ??= new self('lacnic'),
            'nicbr' => self::$known['nicbr'] ??= new self('nicbr'),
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
        return [self::ripe(), self::apnic(), self::arin(), self::lacnic(), self::nicbr()];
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
        return Schemas::rir();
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
