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
 * <p>The status of the account or of a vital. <code>HEALTHY</code> means that there is nothing to fix.
           
 * <code>INFO</code> means that there are some opportunities to improve. <code>WARNING</code> means that
            the
 * account needs attention. <code>INSUFFICIENT_DATA</code> means that Amazon SES has insufficient information
          
 * to assess health.
            <code>DISABLED</code> is reserved.</p>
 */
final class HealthStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#HealthStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function healthy(): self
    {
        return self::$known['HEALTHY'] ??= new self('HEALTHY');
    }

    public static function info(): self
    {
        return self::$known['INFO'] ??= new self('INFO');
    }

    public static function warning(): self
    {
        return self::$known['WARNING'] ??= new self('WARNING');
    }

    public static function insufficientData(): self
    {
        return self::$known['INSUFFICIENT_DATA'] ??= new self('INSUFFICIENT_DATA');
    }

    public static function disabled(): self
    {
        return self::$known['DISABLED'] ??= new self('DISABLED');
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
            'HEALTHY' => self::$known['HEALTHY'] ??= new self('HEALTHY'),
            'INFO' => self::$known['INFO'] ??= new self('INFO'),
            'WARNING' => self::$known['WARNING'] ??= new self('WARNING'),
            'INSUFFICIENT_DATA' => self::$known['INSUFFICIENT_DATA'] ??= new self('INSUFFICIENT_DATA'),
            'DISABLED' => self::$known['DISABLED'] ??= new self('DISABLED'),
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
        return [self::healthy(), self::info(), self::warning(), self::insufficientData(), self::disabled()];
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
        return Schemas::healthStatus();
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
