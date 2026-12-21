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

final class VolumeType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#VolumeType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function standard(): self
    {
        return self::$known['standard'] ??= new self('standard');
    }

    public static function io1(): self
    {
        return self::$known['io1'] ??= new self('io1');
    }

    public static function io2(): self
    {
        return self::$known['io2'] ??= new self('io2');
    }

    public static function gp2(): self
    {
        return self::$known['gp2'] ??= new self('gp2');
    }

    public static function sc1(): self
    {
        return self::$known['sc1'] ??= new self('sc1');
    }

    public static function st1(): self
    {
        return self::$known['st1'] ??= new self('st1');
    }

    public static function gp3(): self
    {
        return self::$known['gp3'] ??= new self('gp3');
    }

    public static function gp3a(): self
    {
        return self::$known['gp3a'] ??= new self('gp3a');
    }

    public static function io2a(): self
    {
        return self::$known['io2a'] ??= new self('io2a');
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
            'standard' => self::$known['standard'] ??= new self('standard'),
            'io1' => self::$known['io1'] ??= new self('io1'),
            'io2' => self::$known['io2'] ??= new self('io2'),
            'gp2' => self::$known['gp2'] ??= new self('gp2'),
            'sc1' => self::$known['sc1'] ??= new self('sc1'),
            'st1' => self::$known['st1'] ??= new self('st1'),
            'gp3' => self::$known['gp3'] ??= new self('gp3'),
            'gp3a' => self::$known['gp3a'] ??= new self('gp3a'),
            'io2a' => self::$known['io2a'] ??= new self('io2a'),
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
        return [self::standard(), self::io1(), self::io2(), self::gp2(), self::sc1(), self::st1(), self::gp3(), self::gp3a(), self::io2a()];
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
        return Schemas::volumeType();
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
