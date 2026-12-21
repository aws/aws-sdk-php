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
 * <p>Why a vital has the status <code>INSUFFICIENT_DATA</code>.
            <code>PENDING</code> means that Amazon SES
 * has not evaluated the account yet. <code>STALE</code> means that
            Amazon SES has no current evaluation of
 * the vital that it can report. <code>NOT_APPLICABLE</code> means that
            no recommendation type applies to
 * the account for the vital. <code>PROBATION</code> and
            <code>SHUTDOWN</code> are reserved.</p>
 */
final class HealthStatusReason implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#HealthStatusReason';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending(): self
    {
        return self::$known['PENDING'] ??= new self('PENDING');
    }

    public static function stale(): self
    {
        return self::$known['STALE'] ??= new self('STALE');
    }

    public static function notApplicable(): self
    {
        return self::$known['NOT_APPLICABLE'] ??= new self('NOT_APPLICABLE');
    }

    public static function probation(): self
    {
        return self::$known['PROBATION'] ??= new self('PROBATION');
    }

    public static function shutdown(): self
    {
        return self::$known['SHUTDOWN'] ??= new self('SHUTDOWN');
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
            'PENDING' => self::$known['PENDING'] ??= new self('PENDING'),
            'STALE' => self::$known['STALE'] ??= new self('STALE'),
            'NOT_APPLICABLE' => self::$known['NOT_APPLICABLE'] ??= new self('NOT_APPLICABLE'),
            'PROBATION' => self::$known['PROBATION'] ??= new self('PROBATION'),
            'SHUTDOWN' => self::$known['SHUTDOWN'] ??= new self('SHUTDOWN'),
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
        return [self::pending(), self::stale(), self::notApplicable(), self::probation(), self::shutdown()];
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
        return Schemas::healthStatusReason();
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
