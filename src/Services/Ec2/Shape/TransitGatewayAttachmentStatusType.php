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

final class TransitGatewayAttachmentStatusType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayAttachmentStatusType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending_acceptance(): self
    {
        return self::$known['pending-acceptance'] ??= new self('pending-acceptance');
    }

    public static function pending(): self
    {
        return self::$known['pending'] ??= new self('pending');
    }

    public static function rejected(): self
    {
        return self::$known['rejected'] ??= new self('rejected');
    }

    public static function available(): self
    {
        return self::$known['available'] ??= new self('available');
    }

    public static function deleting(): self
    {
        return self::$known['deleting'] ??= new self('deleting');
    }

    public static function deleted(): self
    {
        return self::$known['deleted'] ??= new self('deleted');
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
            'pending-acceptance' => self::$known['pending-acceptance'] ??= new self('pending-acceptance'),
            'pending' => self::$known['pending'] ??= new self('pending'),
            'rejected' => self::$known['rejected'] ??= new self('rejected'),
            'available' => self::$known['available'] ??= new self('available'),
            'deleting' => self::$known['deleting'] ??= new self('deleting'),
            'deleted' => self::$known['deleted'] ??= new self('deleted'),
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
        return [self::pending_acceptance(), self::pending(), self::rejected(), self::available(), self::deleting(), self::deleted()];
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
        return Schemas::transitGatewayAttachmentStatusType();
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
