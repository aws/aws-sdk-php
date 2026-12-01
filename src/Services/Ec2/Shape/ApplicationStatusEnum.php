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

final class ApplicationStatusEnum implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ApplicationStatusEnum';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function ok(): self
    {
        return self::$known['ok'] ??= new self('ok');
    }

    public static function impaired(): self
    {
        return self::$known['impaired'] ??= new self('impaired');
    }

    public static function initializing(): self
    {
        return self::$known['initializing'] ??= new self('initializing');
    }

    public static function insufficientData(): self
    {
        return self::$known['insufficient-data'] ??= new self('insufficient-data');
    }

    public static function notApplicable(): self
    {
        return self::$known['not-applicable'] ??= new self('not-applicable');
    }

    public static function suppressed(): self
    {
        return self::$known['suppressed'] ??= new self('suppressed');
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
            'ok' => self::$known['ok'] ??= new self('ok'),
            'impaired' => self::$known['impaired'] ??= new self('impaired'),
            'initializing' => self::$known['initializing'] ??= new self('initializing'),
            'insufficient-data' => self::$known['insufficient-data'] ??= new self('insufficient-data'),
            'not-applicable' => self::$known['not-applicable'] ??= new self('not-applicable'),
            'suppressed' => self::$known['suppressed'] ??= new self('suppressed'),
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
        return [self::ok(), self::impaired(), self::initializing(), self::insufficientData(), self::notApplicable(), self::suppressed()];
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
        return Schemas::applicationStatusEnum();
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
