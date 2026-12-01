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

final class State implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#State';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pendingAcceptance(): self
    {
        return self::$known['PendingAcceptance'] ??= new self('PendingAcceptance');
    }

    public static function pending(): self
    {
        return self::$known['Pending'] ??= new self('Pending');
    }

    public static function available(): self
    {
        return self::$known['Available'] ??= new self('Available');
    }

    public static function deleting(): self
    {
        return self::$known['Deleting'] ??= new self('Deleting');
    }

    public static function deleted(): self
    {
        return self::$known['Deleted'] ??= new self('Deleted');
    }

    public static function rejected(): self
    {
        return self::$known['Rejected'] ??= new self('Rejected');
    }

    public static function failed(): self
    {
        return self::$known['Failed'] ??= new self('Failed');
    }

    public static function expired(): self
    {
        return self::$known['Expired'] ??= new self('Expired');
    }

    public static function partial(): self
    {
        return self::$known['Partial'] ??= new self('Partial');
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
            'PendingAcceptance' => self::$known['PendingAcceptance'] ??= new self('PendingAcceptance'),
            'Pending' => self::$known['Pending'] ??= new self('Pending'),
            'Available' => self::$known['Available'] ??= new self('Available'),
            'Deleting' => self::$known['Deleting'] ??= new self('Deleting'),
            'Deleted' => self::$known['Deleted'] ??= new self('Deleted'),
            'Rejected' => self::$known['Rejected'] ??= new self('Rejected'),
            'Failed' => self::$known['Failed'] ??= new self('Failed'),
            'Expired' => self::$known['Expired'] ??= new self('Expired'),
            'Partial' => self::$known['Partial'] ??= new self('Partial'),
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
        return [self::pendingAcceptance(), self::pending(), self::available(), self::deleting(), self::deleted(), self::rejected(), self::failed(), self::expired(), self::partial()];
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
