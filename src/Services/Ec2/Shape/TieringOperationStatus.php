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

final class TieringOperationStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#TieringOperationStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function archival_in_progress(): self
    {
        return self::$known['archival-in-progress'] ??= new self('archival-in-progress');
    }

    public static function archival_completed(): self
    {
        return self::$known['archival-completed'] ??= new self('archival-completed');
    }

    public static function archival_failed(): self
    {
        return self::$known['archival-failed'] ??= new self('archival-failed');
    }

    public static function temporary_restore_in_progress(): self
    {
        return self::$known['temporary-restore-in-progress'] ??= new self('temporary-restore-in-progress');
    }

    public static function temporary_restore_completed(): self
    {
        return self::$known['temporary-restore-completed'] ??= new self('temporary-restore-completed');
    }

    public static function temporary_restore_failed(): self
    {
        return self::$known['temporary-restore-failed'] ??= new self('temporary-restore-failed');
    }

    public static function permanent_restore_in_progress(): self
    {
        return self::$known['permanent-restore-in-progress'] ??= new self('permanent-restore-in-progress');
    }

    public static function permanent_restore_completed(): self
    {
        return self::$known['permanent-restore-completed'] ??= new self('permanent-restore-completed');
    }

    public static function permanent_restore_failed(): self
    {
        return self::$known['permanent-restore-failed'] ??= new self('permanent-restore-failed');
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
            'archival-in-progress' => self::$known['archival-in-progress'] ??= new self('archival-in-progress'),
            'archival-completed' => self::$known['archival-completed'] ??= new self('archival-completed'),
            'archival-failed' => self::$known['archival-failed'] ??= new self('archival-failed'),
            'temporary-restore-in-progress' => self::$known['temporary-restore-in-progress'] ??= new self('temporary-restore-in-progress'),
            'temporary-restore-completed' => self::$known['temporary-restore-completed'] ??= new self('temporary-restore-completed'),
            'temporary-restore-failed' => self::$known['temporary-restore-failed'] ??= new self('temporary-restore-failed'),
            'permanent-restore-in-progress' => self::$known['permanent-restore-in-progress'] ??= new self('permanent-restore-in-progress'),
            'permanent-restore-completed' => self::$known['permanent-restore-completed'] ??= new self('permanent-restore-completed'),
            'permanent-restore-failed' => self::$known['permanent-restore-failed'] ??= new self('permanent-restore-failed'),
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
        return [self::archival_in_progress(), self::archival_completed(), self::archival_failed(), self::temporary_restore_in_progress(), self::temporary_restore_completed(), self::temporary_restore_failed(), self::permanent_restore_in_progress(), self::permanent_restore_completed(), self::permanent_restore_failed()];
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
        return Schemas::tieringOperationStatus();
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
