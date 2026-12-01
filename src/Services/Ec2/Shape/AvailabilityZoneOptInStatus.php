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

final class AvailabilityZoneOptInStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#AvailabilityZoneOptInStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function opt_in_not_required(): self
    {
        return self::$known['opt-in-not-required'] ??= new self('opt-in-not-required');
    }

    public static function opted_in(): self
    {
        return self::$known['opted-in'] ??= new self('opted-in');
    }

    public static function not_opted_in(): self
    {
        return self::$known['not-opted-in'] ??= new self('not-opted-in');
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
            'opt-in-not-required' => self::$known['opt-in-not-required'] ??= new self('opt-in-not-required'),
            'opted-in' => self::$known['opted-in'] ??= new self('opted-in'),
            'not-opted-in' => self::$known['not-opted-in'] ??= new self('not-opted-in'),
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
        return [self::opt_in_not_required(), self::opted_in(), self::not_opted_in()];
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
        return Schemas::availabilityZoneOptInStatus();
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
