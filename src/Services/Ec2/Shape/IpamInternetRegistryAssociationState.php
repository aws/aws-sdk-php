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

/**
 * <p>The state of an IPAM internet registry association.</p>
 */
final class IpamInternetRegistryAssociationState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamInternetRegistryAssociationState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending_enable(): self
    {
        return self::$known['pending-enable'] ??= new self('pending-enable');
    }

    public static function create_in_progress(): self
    {
        return self::$known['create-in-progress'] ??= new self('create-in-progress');
    }

    public static function create_failed(): self
    {
        return self::$known['create-failed'] ??= new self('create-failed');
    }

    public static function enable_in_progress(): self
    {
        return self::$known['enable-in-progress'] ??= new self('enable-in-progress');
    }

    public static function enable_complete(): self
    {
        return self::$known['enable-complete'] ??= new self('enable-complete');
    }

    public static function enable_failed(): self
    {
        return self::$known['enable-failed'] ??= new self('enable-failed');
    }

    public static function disable_in_progress(): self
    {
        return self::$known['disable-in-progress'] ??= new self('disable-in-progress');
    }

    public static function disable_complete(): self
    {
        return self::$known['disable-complete'] ??= new self('disable-complete');
    }

    public static function disable_failed(): self
    {
        return self::$known['disable-failed'] ??= new self('disable-failed');
    }

    public static function delete_in_progress(): self
    {
        return self::$known['delete-in-progress'] ??= new self('delete-in-progress');
    }

    public static function delete_complete(): self
    {
        return self::$known['delete-complete'] ??= new self('delete-complete');
    }

    public static function delete_failed(): self
    {
        return self::$known['delete-failed'] ??= new self('delete-failed');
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
            'pending-enable' => self::$known['pending-enable'] ??= new self('pending-enable'),
            'create-in-progress' => self::$known['create-in-progress'] ??= new self('create-in-progress'),
            'create-failed' => self::$known['create-failed'] ??= new self('create-failed'),
            'enable-in-progress' => self::$known['enable-in-progress'] ??= new self('enable-in-progress'),
            'enable-complete' => self::$known['enable-complete'] ??= new self('enable-complete'),
            'enable-failed' => self::$known['enable-failed'] ??= new self('enable-failed'),
            'disable-in-progress' => self::$known['disable-in-progress'] ??= new self('disable-in-progress'),
            'disable-complete' => self::$known['disable-complete'] ??= new self('disable-complete'),
            'disable-failed' => self::$known['disable-failed'] ??= new self('disable-failed'),
            'delete-in-progress' => self::$known['delete-in-progress'] ??= new self('delete-in-progress'),
            'delete-complete' => self::$known['delete-complete'] ??= new self('delete-complete'),
            'delete-failed' => self::$known['delete-failed'] ??= new self('delete-failed'),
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
        return [self::pending_enable(), self::create_in_progress(), self::create_failed(), self::enable_in_progress(), self::enable_complete(), self::enable_failed(), self::disable_in_progress(), self::disable_complete(), self::disable_failed(), self::delete_in_progress(), self::delete_complete(), self::delete_failed()];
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
        return Schemas::ipamInternetRegistryAssociationState();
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
