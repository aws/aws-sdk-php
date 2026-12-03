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
 * <p>The type of delivery events:</p>
         <ul>
            <li>
               <p>
                 
 * <code>OPEN</code> - Open event for emails including open trackers.
                    Excludes opens for emails
 * addressed to more than one recipient.</p>
            </li>
            <li>
               <p>
                 
 * <code>CLICK</code> - Click event for emails including wrapped links.
                    Excludes clicks for emails
 * addressed to more than one recipient.</p>
            </li>
         </ul>
 */
final class EngagementEventType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#EngagementEventType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function open(): self
    {
        return self::$known['OPEN'] ??= new self('OPEN');
    }

    public static function click(): self
    {
        return self::$known['CLICK'] ??= new self('CLICK');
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
            'OPEN' => self::$known['OPEN'] ??= new self('OPEN'),
            'CLICK' => self::$known['CLICK'] ??= new self('CLICK'),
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
        return [self::open(), self::click()];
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
        return Schemas::engagementEventType();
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
