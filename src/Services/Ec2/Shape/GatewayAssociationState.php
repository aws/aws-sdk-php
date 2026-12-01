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

final class GatewayAssociationState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#GatewayAssociationState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function associated(): self
    {
        return self::$known['associated'] ??= new self('associated');
    }

    public static function not_associated(): self
    {
        return self::$known['not-associated'] ??= new self('not-associated');
    }

    public static function associating(): self
    {
        return self::$known['associating'] ??= new self('associating');
    }

    public static function disassociating(): self
    {
        return self::$known['disassociating'] ??= new self('disassociating');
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
            'associated' => self::$known['associated'] ??= new self('associated'),
            'not-associated' => self::$known['not-associated'] ??= new self('not-associated'),
            'associating' => self::$known['associating'] ??= new self('associating'),
            'disassociating' => self::$known['disassociating'] ??= new self('disassociating'),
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
        return [self::associated(), self::not_associated(), self::associating(), self::disassociating()];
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
        return Schemas::gatewayAssociationState();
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
