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

final class AcceleratorType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#AcceleratorType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function gpu(): self
    {
        return self::$known['gpu'] ??= new self('gpu');
    }

    public static function fpga(): self
    {
        return self::$known['fpga'] ??= new self('fpga');
    }

    public static function inference(): self
    {
        return self::$known['inference'] ??= new self('inference');
    }

    public static function media(): self
    {
        return self::$known['media'] ??= new self('media');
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
            'gpu' => self::$known['gpu'] ??= new self('gpu'),
            'fpga' => self::$known['fpga'] ??= new self('fpga'),
            'inference' => self::$known['inference'] ??= new self('inference'),
            'media' => self::$known['media'] ??= new self('media'),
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
        return [self::gpu(), self::fpga(), self::inference(), self::media()];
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
        return Schemas::acceleratorType();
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
