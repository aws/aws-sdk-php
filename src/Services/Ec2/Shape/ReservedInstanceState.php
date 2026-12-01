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

final class ReservedInstanceState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedInstanceState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function payment_pending(): self
    {
        return self::$known['payment-pending'] ??= new self('payment-pending');
    }

    public static function active(): self
    {
        return self::$known['active'] ??= new self('active');
    }

    public static function payment_failed(): self
    {
        return self::$known['payment-failed'] ??= new self('payment-failed');
    }

    public static function retired(): self
    {
        return self::$known['retired'] ??= new self('retired');
    }

    public static function queued(): self
    {
        return self::$known['queued'] ??= new self('queued');
    }

    public static function queued_deleted(): self
    {
        return self::$known['queued-deleted'] ??= new self('queued-deleted');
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
            'payment-pending' => self::$known['payment-pending'] ??= new self('payment-pending'),
            'active' => self::$known['active'] ??= new self('active'),
            'payment-failed' => self::$known['payment-failed'] ??= new self('payment-failed'),
            'retired' => self::$known['retired'] ??= new self('retired'),
            'queued' => self::$known['queued'] ??= new self('queued'),
            'queued-deleted' => self::$known['queued-deleted'] ??= new self('queued-deleted'),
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
        return [self::payment_pending(), self::active(), self::payment_failed(), self::retired(), self::queued(), self::queued_deleted()];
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
        return Schemas::reservedInstanceState();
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
