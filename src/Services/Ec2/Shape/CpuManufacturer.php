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

final class CpuManufacturer implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#CpuManufacturer';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function intel(): self
    {
        return self::$known['intel'] ??= new self('intel');
    }

    public static function amd(): self
    {
        return self::$known['amd'] ??= new self('amd');
    }

    public static function amazonWebServices(): self
    {
        return self::$known['amazon-web-services'] ??= new self('amazon-web-services');
    }

    public static function apple(): self
    {
        return self::$known['apple'] ??= new self('apple');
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
            'intel' => self::$known['intel'] ??= new self('intel'),
            'amd' => self::$known['amd'] ??= new self('amd'),
            'amazon-web-services' => self::$known['amazon-web-services'] ??= new self('amazon-web-services'),
            'apple' => self::$known['apple'] ??= new self('apple'),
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
        return [self::intel(), self::amd(), self::amazonWebServices(), self::apple()];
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
        return Schemas::cpuManufacturer();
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
