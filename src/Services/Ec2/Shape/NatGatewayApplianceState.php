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

final class NatGatewayApplianceState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#NatGatewayApplianceState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function attaching(): self
    {
        return self::$known['attaching'] ??= new self('attaching');
    }

    public static function attached(): self
    {
        return self::$known['attached'] ??= new self('attached');
    }

    public static function detaching(): self
    {
        return self::$known['detaching'] ??= new self('detaching');
    }

    public static function detached(): self
    {
        return self::$known['detached'] ??= new self('detached');
    }

    public static function attachFailed(): self
    {
        return self::$known['attach-failed'] ??= new self('attach-failed');
    }

    public static function detachFailed(): self
    {
        return self::$known['detach-failed'] ??= new self('detach-failed');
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
            'attaching' => self::$known['attaching'] ??= new self('attaching'),
            'attached' => self::$known['attached'] ??= new self('attached'),
            'detaching' => self::$known['detaching'] ??= new self('detaching'),
            'detached' => self::$known['detached'] ??= new self('detached'),
            'attach-failed' => self::$known['attach-failed'] ??= new self('attach-failed'),
            'detach-failed' => self::$known['detach-failed'] ??= new self('detach-failed'),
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
        return [self::attaching(), self::attached(), self::detaching(), self::detached(), self::attachFailed(), self::detachFailed()];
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
        return Schemas::natGatewayApplianceState();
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
