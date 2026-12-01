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

final class CapacityReservationState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function active(): self
    {
        return self::$known['active'] ??= new self('active');
    }

    public static function expired(): self
    {
        return self::$known['expired'] ??= new self('expired');
    }

    public static function cancelled(): self
    {
        return self::$known['cancelled'] ??= new self('cancelled');
    }

    public static function pending(): self
    {
        return self::$known['pending'] ??= new self('pending');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function scheduled(): self
    {
        return self::$known['scheduled'] ??= new self('scheduled');
    }

    public static function payment_pending(): self
    {
        return self::$known['payment-pending'] ??= new self('payment-pending');
    }

    public static function payment_failed(): self
    {
        return self::$known['payment-failed'] ??= new self('payment-failed');
    }

    public static function assessing(): self
    {
        return self::$known['assessing'] ??= new self('assessing');
    }

    public static function delayed(): self
    {
        return self::$known['delayed'] ??= new self('delayed');
    }

    public static function unsupported(): self
    {
        return self::$known['unsupported'] ??= new self('unsupported');
    }

    public static function cancelling(): self
    {
        return self::$known['cancelling'] ??= new self('cancelling');
    }

    public static function unavailable(): self
    {
        return self::$known['unavailable'] ??= new self('unavailable');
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
            'active' => self::$known['active'] ??= new self('active'),
            'expired' => self::$known['expired'] ??= new self('expired'),
            'cancelled' => self::$known['cancelled'] ??= new self('cancelled'),
            'pending' => self::$known['pending'] ??= new self('pending'),
            'failed' => self::$known['failed'] ??= new self('failed'),
            'scheduled' => self::$known['scheduled'] ??= new self('scheduled'),
            'payment-pending' => self::$known['payment-pending'] ??= new self('payment-pending'),
            'payment-failed' => self::$known['payment-failed'] ??= new self('payment-failed'),
            'assessing' => self::$known['assessing'] ??= new self('assessing'),
            'delayed' => self::$known['delayed'] ??= new self('delayed'),
            'unsupported' => self::$known['unsupported'] ??= new self('unsupported'),
            'cancelling' => self::$known['cancelling'] ??= new self('cancelling'),
            'unavailable' => self::$known['unavailable'] ??= new self('unavailable'),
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
        return [self::active(), self::expired(), self::cancelled(), self::pending(), self::failed(), self::scheduled(), self::payment_pending(), self::payment_failed(), self::assessing(), self::delayed(), self::unsupported(), self::cancelling(), self::unavailable()];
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
        return Schemas::capacityReservationState();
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
