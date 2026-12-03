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
 * <p>An email sending event type. For example, email sends, opens, and bounces are all
            email events.</p>
 */
final class EventType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#EventType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function send(): self
    {
        return self::$known['SEND'] ??= new self('SEND');
    }

    public static function reject(): self
    {
        return self::$known['REJECT'] ??= new self('REJECT');
    }

    public static function bounce(): self
    {
        return self::$known['BOUNCE'] ??= new self('BOUNCE');
    }

    public static function complaint(): self
    {
        return self::$known['COMPLAINT'] ??= new self('COMPLAINT');
    }

    public static function delivery(): self
    {
        return self::$known['DELIVERY'] ??= new self('DELIVERY');
    }

    public static function open(): self
    {
        return self::$known['OPEN'] ??= new self('OPEN');
    }

    public static function click(): self
    {
        return self::$known['CLICK'] ??= new self('CLICK');
    }

    public static function renderingFailure(): self
    {
        return self::$known['RENDERING_FAILURE'] ??= new self('RENDERING_FAILURE');
    }

    public static function deliveryDelay(): self
    {
        return self::$known['DELIVERY_DELAY'] ??= new self('DELIVERY_DELAY');
    }

    public static function subscription(): self
    {
        return self::$known['SUBSCRIPTION'] ??= new self('SUBSCRIPTION');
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
            'SEND' => self::$known['SEND'] ??= new self('SEND'),
            'REJECT' => self::$known['REJECT'] ??= new self('REJECT'),
            'BOUNCE' => self::$known['BOUNCE'] ??= new self('BOUNCE'),
            'COMPLAINT' => self::$known['COMPLAINT'] ??= new self('COMPLAINT'),
            'DELIVERY' => self::$known['DELIVERY'] ??= new self('DELIVERY'),
            'OPEN' => self::$known['OPEN'] ??= new self('OPEN'),
            'CLICK' => self::$known['CLICK'] ??= new self('CLICK'),
            'RENDERING_FAILURE' => self::$known['RENDERING_FAILURE'] ??= new self('RENDERING_FAILURE'),
            'DELIVERY_DELAY' => self::$known['DELIVERY_DELAY'] ??= new self('DELIVERY_DELAY'),
            'SUBSCRIPTION' => self::$known['SUBSCRIPTION'] ??= new self('SUBSCRIPTION'),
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
        return [self::send(), self::reject(), self::bounce(), self::complaint(), self::delivery(), self::open(), self::click(), self::renderingFailure(), self::deliveryDelay(), self::subscription()];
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
        return Schemas::eventType();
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
