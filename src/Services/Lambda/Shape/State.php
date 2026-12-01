<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class State implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#State';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending(): self
    {
        return self::$known['Pending'] ??= new self('Pending');
    }

    public static function active(): self
    {
        return self::$known['Active'] ??= new self('Active');
    }

    public static function inactive(): self
    {
        return self::$known['Inactive'] ??= new self('Inactive');
    }

    public static function failed(): self
    {
        return self::$known['Failed'] ??= new self('Failed');
    }

    public static function deactivating(): self
    {
        return self::$known['Deactivating'] ??= new self('Deactivating');
    }

    public static function deactivated(): self
    {
        return self::$known['Deactivated'] ??= new self('Deactivated');
    }

    public static function activeNonInvocable(): self
    {
        return self::$known['ActiveNonInvocable'] ??= new self('ActiveNonInvocable');
    }

    public static function deleting(): self
    {
        return self::$known['Deleting'] ??= new self('Deleting');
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
            'Pending' => self::$known['Pending'] ??= new self('Pending'),
            'Active' => self::$known['Active'] ??= new self('Active'),
            'Inactive' => self::$known['Inactive'] ??= new self('Inactive'),
            'Failed' => self::$known['Failed'] ??= new self('Failed'),
            'Deactivating' => self::$known['Deactivating'] ??= new self('Deactivating'),
            'Deactivated' => self::$known['Deactivated'] ??= new self('Deactivated'),
            'ActiveNonInvocable' => self::$known['ActiveNonInvocable'] ??= new self('ActiveNonInvocable'),
            'Deleting' => self::$known['Deleting'] ??= new self('Deleting'),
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
        return [self::pending(), self::active(), self::inactive(), self::failed(), self::deactivating(), self::deactivated(), self::activeNonInvocable(), self::deleting()];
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
        return Schemas::state();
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
