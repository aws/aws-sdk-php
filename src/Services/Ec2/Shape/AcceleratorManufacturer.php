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

final class AcceleratorManufacturer implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#AcceleratorManufacturer';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function amazonWebServices(): self
    {
        return self::$known['amazon-web-services'] ??= new self('amazon-web-services');
    }

    public static function amd(): self
    {
        return self::$known['amd'] ??= new self('amd');
    }

    public static function nvidia(): self
    {
        return self::$known['nvidia'] ??= new self('nvidia');
    }

    public static function xilinx(): self
    {
        return self::$known['xilinx'] ??= new self('xilinx');
    }

    public static function habana(): self
    {
        return self::$known['habana'] ??= new self('habana');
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
            'amazon-web-services' => self::$known['amazon-web-services'] ??= new self('amazon-web-services'),
            'amd' => self::$known['amd'] ??= new self('amd'),
            'nvidia' => self::$known['nvidia'] ??= new self('nvidia'),
            'xilinx' => self::$known['xilinx'] ??= new self('xilinx'),
            'habana' => self::$known['habana'] ??= new self('habana'),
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
        return [self::amazonWebServices(), self::amd(), self::nvidia(), self::xilinx(), self::habana()];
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
        return Schemas::acceleratorManufacturer();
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
