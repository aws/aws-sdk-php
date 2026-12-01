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

final class AsnAssociationState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#AsnAssociationState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function disassociated(): self
    {
        return self::$known['disassociated'] ??= new self('disassociated');
    }

    public static function failed_disassociation(): self
    {
        return self::$known['failed-disassociation'] ??= new self('failed-disassociation');
    }

    public static function failed_association(): self
    {
        return self::$known['failed-association'] ??= new self('failed-association');
    }

    public static function pending_disassociation(): self
    {
        return self::$known['pending-disassociation'] ??= new self('pending-disassociation');
    }

    public static function pending_association(): self
    {
        return self::$known['pending-association'] ??= new self('pending-association');
    }

    public static function associated(): self
    {
        return self::$known['associated'] ??= new self('associated');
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
            'disassociated' => self::$known['disassociated'] ??= new self('disassociated'),
            'failed-disassociation' => self::$known['failed-disassociation'] ??= new self('failed-disassociation'),
            'failed-association' => self::$known['failed-association'] ??= new self('failed-association'),
            'pending-disassociation' => self::$known['pending-disassociation'] ??= new self('pending-disassociation'),
            'pending-association' => self::$known['pending-association'] ??= new self('pending-association'),
            'associated' => self::$known['associated'] ??= new self('associated'),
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
        return [self::disassociated(), self::failed_disassociation(), self::failed_association(), self::pending_disassociation(), self::pending_association(), self::associated()];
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
        return Schemas::asnAssociationState();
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
