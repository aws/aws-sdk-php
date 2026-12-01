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

final class CapacityReservationFleetState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationFleetState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function submitted(): self
    {
        return self::$known['submitted'] ??= new self('submitted');
    }

    public static function modifying(): self
    {
        return self::$known['modifying'] ??= new self('modifying');
    }

    public static function active(): self
    {
        return self::$known['active'] ??= new self('active');
    }

    public static function partiallyFulfilled(): self
    {
        return self::$known['partially_fulfilled'] ??= new self('partially_fulfilled');
    }

    public static function expiring(): self
    {
        return self::$known['expiring'] ??= new self('expiring');
    }

    public static function expired(): self
    {
        return self::$known['expired'] ??= new self('expired');
    }

    public static function cancelling(): self
    {
        return self::$known['cancelling'] ??= new self('cancelling');
    }

    public static function cancelled(): self
    {
        return self::$known['cancelled'] ??= new self('cancelled');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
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
            'submitted' => self::$known['submitted'] ??= new self('submitted'),
            'modifying' => self::$known['modifying'] ??= new self('modifying'),
            'active' => self::$known['active'] ??= new self('active'),
            'partially_fulfilled' => self::$known['partially_fulfilled'] ??= new self('partially_fulfilled'),
            'expiring' => self::$known['expiring'] ??= new self('expiring'),
            'expired' => self::$known['expired'] ??= new self('expired'),
            'cancelling' => self::$known['cancelling'] ??= new self('cancelling'),
            'cancelled' => self::$known['cancelled'] ??= new self('cancelled'),
            'failed' => self::$known['failed'] ??= new self('failed'),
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
        return [self::submitted(), self::modifying(), self::active(), self::partiallyFulfilled(), self::expiring(), self::expired(), self::cancelling(), self::cancelled(), self::failed()];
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
        return Schemas::capacityReservationFleetState();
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
