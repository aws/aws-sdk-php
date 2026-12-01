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

final class IngestionStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IngestionStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function initialIngestionInProgress(): self
    {
        return self::$known['initial-ingestion-in-progress'] ??= new self('initial-ingestion-in-progress');
    }

    public static function ingestionComplete(): self
    {
        return self::$known['ingestion-complete'] ??= new self('ingestion-complete');
    }

    public static function ingestionFailed(): self
    {
        return self::$known['ingestion-failed'] ??= new self('ingestion-failed');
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
            'initial-ingestion-in-progress' => self::$known['initial-ingestion-in-progress'] ??= new self('initial-ingestion-in-progress'),
            'ingestion-complete' => self::$known['ingestion-complete'] ??= new self('ingestion-complete'),
            'ingestion-failed' => self::$known['ingestion-failed'] ??= new self('ingestion-failed'),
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
        return [self::initialIngestionInProgress(), self::ingestionComplete(), self::ingestionFailed()];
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
        return Schemas::ingestionStatus();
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
