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

final class RIProductDescription implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#RIProductDescription';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function linux_UNIX(): self
    {
        return self::$known['Linux/UNIX'] ??= new self('Linux/UNIX');
    }

    public static function linux_UNIX_Amazon_VPC_(): self
    {
        return self::$known['Linux/UNIX (Amazon VPC)'] ??= new self('Linux/UNIX (Amazon VPC)');
    }

    public static function windows(): self
    {
        return self::$known['Windows'] ??= new self('Windows');
    }

    public static function windows_Amazon_VPC_(): self
    {
        return self::$known['Windows (Amazon VPC)'] ??= new self('Windows (Amazon VPC)');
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
            'Linux/UNIX' => self::$known['Linux/UNIX'] ??= new self('Linux/UNIX'),
            'Linux/UNIX (Amazon VPC)' => self::$known['Linux/UNIX (Amazon VPC)'] ??= new self('Linux/UNIX (Amazon VPC)'),
            'Windows' => self::$known['Windows'] ??= new self('Windows'),
            'Windows (Amazon VPC)' => self::$known['Windows (Amazon VPC)'] ??= new self('Windows (Amazon VPC)'),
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
        return [self::linux_UNIX(), self::linux_UNIX_Amazon_VPC_(), self::windows(), self::windows_Amazon_VPC_()];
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
        return Schemas::rIProductDescription();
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
