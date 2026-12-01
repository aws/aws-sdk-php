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

final class CapacityReservationBillingRequestStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationBillingRequestStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending(): self
    {
        return self::$known['pending'] ??= new self('pending');
    }

    public static function accepted(): self
    {
        return self::$known['accepted'] ??= new self('accepted');
    }

    public static function rejected(): self
    {
        return self::$known['rejected'] ??= new self('rejected');
    }

    public static function cancelled(): self
    {
        return self::$known['cancelled'] ??= new self('cancelled');
    }

    public static function revoked(): self
    {
        return self::$known['revoked'] ??= new self('revoked');
    }

    public static function expired(): self
    {
        return self::$known['expired'] ??= new self('expired');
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
            'pending' => self::$known['pending'] ??= new self('pending'),
            'accepted' => self::$known['accepted'] ??= new self('accepted'),
            'rejected' => self::$known['rejected'] ??= new self('rejected'),
            'cancelled' => self::$known['cancelled'] ??= new self('cancelled'),
            'revoked' => self::$known['revoked'] ??= new self('revoked'),
            'expired' => self::$known['expired'] ??= new self('expired'),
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
        return [self::pending(), self::accepted(), self::rejected(), self::cancelled(), self::revoked(), self::expired()];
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
        return Schemas::capacityReservationBillingRequestStatus();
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
