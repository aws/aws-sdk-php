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

final class AcceleratorName implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#AcceleratorName';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function a100(): self
    {
        return self::$known['a100'] ??= new self('a100');
    }

    public static function inferentia(): self
    {
        return self::$known['inferentia'] ??= new self('inferentia');
    }

    public static function k520(): self
    {
        return self::$known['k520'] ??= new self('k520');
    }

    public static function k80(): self
    {
        return self::$known['k80'] ??= new self('k80');
    }

    public static function m60(): self
    {
        return self::$known['m60'] ??= new self('m60');
    }

    public static function radeonProV520(): self
    {
        return self::$known['radeon-pro-v520'] ??= new self('radeon-pro-v520');
    }

    public static function t4(): self
    {
        return self::$known['t4'] ??= new self('t4');
    }

    public static function vu9p(): self
    {
        return self::$known['vu9p'] ??= new self('vu9p');
    }

    public static function v100(): self
    {
        return self::$known['v100'] ??= new self('v100');
    }

    public static function a10g(): self
    {
        return self::$known['a10g'] ??= new self('a10g');
    }

    public static function h100(): self
    {
        return self::$known['h100'] ??= new self('h100');
    }

    public static function t4g(): self
    {
        return self::$known['t4g'] ??= new self('t4g');
    }

    public static function l40s(): self
    {
        return self::$known['l40s'] ??= new self('l40s');
    }

    public static function l4(): self
    {
        return self::$known['l4'] ??= new self('l4');
    }

    public static function gaudiHl205(): self
    {
        return self::$known['gaudi-hl-205'] ??= new self('gaudi-hl-205');
    }

    public static function inferentia2(): self
    {
        return self::$known['inferentia2'] ??= new self('inferentia2');
    }

    public static function trainium(): self
    {
        return self::$known['trainium'] ??= new self('trainium');
    }

    public static function trainium2(): self
    {
        return self::$known['trainium2'] ??= new self('trainium2');
    }

    public static function u30(): self
    {
        return self::$known['u30'] ??= new self('u30');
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
            'a100' => self::$known['a100'] ??= new self('a100'),
            'inferentia' => self::$known['inferentia'] ??= new self('inferentia'),
            'k520' => self::$known['k520'] ??= new self('k520'),
            'k80' => self::$known['k80'] ??= new self('k80'),
            'm60' => self::$known['m60'] ??= new self('m60'),
            'radeon-pro-v520' => self::$known['radeon-pro-v520'] ??= new self('radeon-pro-v520'),
            't4' => self::$known['t4'] ??= new self('t4'),
            'vu9p' => self::$known['vu9p'] ??= new self('vu9p'),
            'v100' => self::$known['v100'] ??= new self('v100'),
            'a10g' => self::$known['a10g'] ??= new self('a10g'),
            'h100' => self::$known['h100'] ??= new self('h100'),
            't4g' => self::$known['t4g'] ??= new self('t4g'),
            'l40s' => self::$known['l40s'] ??= new self('l40s'),
            'l4' => self::$known['l4'] ??= new self('l4'),
            'gaudi-hl-205' => self::$known['gaudi-hl-205'] ??= new self('gaudi-hl-205'),
            'inferentia2' => self::$known['inferentia2'] ??= new self('inferentia2'),
            'trainium' => self::$known['trainium'] ??= new self('trainium'),
            'trainium2' => self::$known['trainium2'] ??= new self('trainium2'),
            'u30' => self::$known['u30'] ??= new self('u30'),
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
        return [self::a100(), self::inferentia(), self::k520(), self::k80(), self::m60(), self::radeonProV520(), self::t4(), self::vu9p(), self::v100(), self::a10g(), self::h100(), self::t4g(), self::l40s(), self::l4(), self::gaudiHl205(), self::inferentia2(), self::trainium(), self::trainium2(), self::u30()];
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
        return Schemas::acceleratorName();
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
