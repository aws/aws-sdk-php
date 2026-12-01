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

final class ReservationState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ReservationState';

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

    public static function scheduled(): self
    {
        return self::$known['scheduled'] ??= new self('scheduled');
    }

    public static function pending(): self
    {
        return self::$known['pending'] ??= new self('pending');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function delayed(): self
    {
        return self::$known['delayed'] ??= new self('delayed');
    }

    public static function unsupported(): self
    {
        return self::$known['unsupported'] ??= new self('unsupported');
    }

    public static function paymentPending(): self
    {
        return self::$known['payment-pending'] ??= new self('payment-pending');
    }

    public static function paymentFailed(): self
    {
        return self::$known['payment-failed'] ??= new self('payment-failed');
    }

    public static function retired(): self
    {
        return self::$known['retired'] ??= new self('retired');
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
            'scheduled' => self::$known['scheduled'] ??= new self('scheduled'),
            'pending' => self::$known['pending'] ??= new self('pending'),
            'failed' => self::$known['failed'] ??= new self('failed'),
            'delayed' => self::$known['delayed'] ??= new self('delayed'),
            'unsupported' => self::$known['unsupported'] ??= new self('unsupported'),
            'payment-pending' => self::$known['payment-pending'] ??= new self('payment-pending'),
            'payment-failed' => self::$known['payment-failed'] ??= new self('payment-failed'),
            'retired' => self::$known['retired'] ??= new self('retired'),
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
        return [self::active(), self::expired(), self::cancelled(), self::scheduled(), self::pending(), self::failed(), self::delayed(), self::unsupported(), self::paymentPending(), self::paymentFailed(), self::retired()];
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
        return Schemas::reservationState();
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
