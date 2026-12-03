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
 * <p>The type of data source of an export, can be one of the following:</p>
         <ul>
            <li>
            
 * <p>
                  <code>METRICS_DATA</code> - The metrics export.</p>
            </li>
            <li>
        
 * <p>
                  <code>MESSAGE_INSIGHTS</code> - The Message Insights export.</p>
            </li>
        
 * </ul>
 */
final class ExportSourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#ExportSourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function metricsData(): self
    {
        return self::$known['METRICS_DATA'] ??= new self('METRICS_DATA');
    }

    public static function messageInsights(): self
    {
        return self::$known['MESSAGE_INSIGHTS'] ??= new self('MESSAGE_INSIGHTS');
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
            'METRICS_DATA' => self::$known['METRICS_DATA'] ??= new self('METRICS_DATA'),
            'MESSAGE_INSIGHTS' => self::$known['MESSAGE_INSIGHTS'] ??= new self('MESSAGE_INSIGHTS'),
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
        return [self::metricsData(), self::messageInsights()];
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
        return Schemas::exportSourceType();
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
