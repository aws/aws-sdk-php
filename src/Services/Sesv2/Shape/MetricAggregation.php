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
 * <p>The aggregation to apply to a metric, can be one of the following:</p>
         <ul>
            <li>
            
 * <p>
                  <code>VOLUME</code> - The volume of events for this metric.</p>
            </li>
           
 * <li>
               <p>
                  <code>RATE</code> - The rate for this metric relative to the
              
 * <code>SEND</code> metric volume.</p>
            </li>
         </ul>
 */
final class MetricAggregation implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#MetricAggregation';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function rate(): self
    {
        return self::$known['RATE'] ??= new self('RATE');
    }

    public static function volume(): self
    {
        return self::$known['VOLUME'] ??= new self('VOLUME');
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
            'RATE' => self::$known['RATE'] ??= new self('RATE'),
            'VOLUME' => self::$known['VOLUME'] ??= new self('VOLUME'),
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
        return [self::rate(), self::volume()];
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
        return Schemas::metricAggregation();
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
