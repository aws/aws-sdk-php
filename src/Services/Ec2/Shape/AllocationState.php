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

final class AllocationState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#AllocationState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function available(): self
    {
        return self::$known['available'] ??= new self('available');
    }

    public static function under_assessment(): self
    {
        return self::$known['under-assessment'] ??= new self('under-assessment');
    }

    public static function permanent_failure(): self
    {
        return self::$known['permanent-failure'] ??= new self('permanent-failure');
    }

    public static function released(): self
    {
        return self::$known['released'] ??= new self('released');
    }

    public static function released_permanent_failure(): self
    {
        return self::$known['released-permanent-failure'] ??= new self('released-permanent-failure');
    }

    public static function pending(): self
    {
        return self::$known['pending'] ??= new self('pending');
    }

    public static function configuring(): self
    {
        return self::$known['configuring'] ??= new self('configuring');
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
            'available' => self::$known['available'] ??= new self('available'),
            'under-assessment' => self::$known['under-assessment'] ??= new self('under-assessment'),
            'permanent-failure' => self::$known['permanent-failure'] ??= new self('permanent-failure'),
            'released' => self::$known['released'] ??= new self('released'),
            'released-permanent-failure' => self::$known['released-permanent-failure'] ??= new self('released-permanent-failure'),
            'pending' => self::$known['pending'] ??= new self('pending'),
            'configuring' => self::$known['configuring'] ??= new self('configuring'),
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
        return [self::available(), self::under_assessment(), self::permanent_failure(), self::released(), self::released_permanent_failure(), self::pending(), self::configuring()];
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
        return Schemas::allocationState();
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
