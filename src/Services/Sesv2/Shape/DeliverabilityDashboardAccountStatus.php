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
 * <p>The current status of your Deliverability dashboard subscription. If this value is
               
 * <code>PENDING_EXPIRATION</code>, your subscription is scheduled to expire at the end
            of the current
 * calendar month.</p>
 */
final class DeliverabilityDashboardAccountStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#DeliverabilityDashboardAccountStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function active(): self
    {
        return self::$known['ACTIVE'] ??= new self('ACTIVE');
    }

    public static function pendingExpiration(): self
    {
        return self::$known['PENDING_EXPIRATION'] ??= new self('PENDING_EXPIRATION');
    }

    public static function disabled(): self
    {
        return self::$known['DISABLED'] ??= new self('DISABLED');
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
            'ACTIVE' => self::$known['ACTIVE'] ??= new self('ACTIVE'),
            'PENDING_EXPIRATION' => self::$known['PENDING_EXPIRATION'] ??= new self('PENDING_EXPIRATION'),
            'DISABLED' => self::$known['DISABLED'] ??= new self('DISABLED'),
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
        return [self::active(), self::pendingExpiration(), self::disabled()];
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
        return Schemas::deliverabilityDashboardAccountStatus();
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
