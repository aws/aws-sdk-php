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

final class CancelBatchErrorCode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#CancelBatchErrorCode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function fleetRequestIdDoesNotExist(): self
    {
        return self::$known['fleetRequestIdDoesNotExist'] ??= new self('fleetRequestIdDoesNotExist');
    }

    public static function fleetRequestIdMalformed(): self
    {
        return self::$known['fleetRequestIdMalformed'] ??= new self('fleetRequestIdMalformed');
    }

    public static function fleetRequestNotInCancellableState(): self
    {
        return self::$known['fleetRequestNotInCancellableState'] ??= new self('fleetRequestNotInCancellableState');
    }

    public static function unexpectedError(): self
    {
        return self::$known['unexpectedError'] ??= new self('unexpectedError');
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
            'fleetRequestIdDoesNotExist' => self::$known['fleetRequestIdDoesNotExist'] ??= new self('fleetRequestIdDoesNotExist'),
            'fleetRequestIdMalformed' => self::$known['fleetRequestIdMalformed'] ??= new self('fleetRequestIdMalformed'),
            'fleetRequestNotInCancellableState' => self::$known['fleetRequestNotInCancellableState'] ??= new self('fleetRequestNotInCancellableState'),
            'unexpectedError' => self::$known['unexpectedError'] ??= new self('unexpectedError'),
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
        return [self::fleetRequestIdDoesNotExist(), self::fleetRequestIdMalformed(), self::fleetRequestNotInCancellableState(), self::unexpectedError()];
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
        return Schemas::cancelBatchErrorCode();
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
