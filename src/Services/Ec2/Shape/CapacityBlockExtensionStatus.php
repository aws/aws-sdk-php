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

final class CapacityBlockExtensionStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityBlockExtensionStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function paymentPending(): self
    {
        return self::$known['payment-pending'] ??= new self('payment-pending');
    }

    public static function paymentFailed(): self
    {
        return self::$known['payment-failed'] ??= new self('payment-failed');
    }

    public static function paymentSucceeded(): self
    {
        return self::$known['payment-succeeded'] ??= new self('payment-succeeded');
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
            'payment-failed' => self::$known['payment-failed'] ??= new self('payment-failed'),
            'payment-succeeded' => self::$known['payment-succeeded'] ??= new self('payment-succeeded'),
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
        return [self::paymentPending(), self::paymentFailed(), self::paymentSucceeded()];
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
        return Schemas::capacityBlockExtensionStatus();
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
