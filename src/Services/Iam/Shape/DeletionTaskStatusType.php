<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class DeletionTaskStatusType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#DeletionTaskStatusType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function succeeded(): self
    {
        return self::$known['SUCCEEDED'] ??= new self('SUCCEEDED');
    }

    public static function inProgress(): self
    {
        return self::$known['IN_PROGRESS'] ??= new self('IN_PROGRESS');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
    }

    public static function notStarted(): self
    {
        return self::$known['NOT_STARTED'] ??= new self('NOT_STARTED');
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
            'SUCCEEDED' => self::$known['SUCCEEDED'] ??= new self('SUCCEEDED'),
            'IN_PROGRESS' => self::$known['IN_PROGRESS'] ??= new self('IN_PROGRESS'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
            'NOT_STARTED' => self::$known['NOT_STARTED'] ??= new self('NOT_STARTED'),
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
        return [self::succeeded(), self::inProgress(), self::failed(), self::notStarted()];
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
        return Schemas::deletionTaskStatusType();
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
