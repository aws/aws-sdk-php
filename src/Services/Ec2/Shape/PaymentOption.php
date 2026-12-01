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

final class PaymentOption implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#PaymentOption';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function allUpfront(): self
    {
        return self::$known['AllUpfront'] ??= new self('AllUpfront');
    }

    public static function partialUpfront(): self
    {
        return self::$known['PartialUpfront'] ??= new self('PartialUpfront');
    }

    public static function noUpfront(): self
    {
        return self::$known['NoUpfront'] ??= new self('NoUpfront');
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
            'AllUpfront' => self::$known['AllUpfront'] ??= new self('AllUpfront'),
            'PartialUpfront' => self::$known['PartialUpfront'] ??= new self('PartialUpfront'),
            'NoUpfront' => self::$known['NoUpfront'] ??= new self('NoUpfront'),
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
        return [self::allUpfront(), self::partialUpfront(), self::noUpfront()];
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
        return Schemas::paymentOption();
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
