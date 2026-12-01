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

final class LaunchTemplateErrorCode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateErrorCode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function launchTemplateIdDoesNotExist(): self
    {
        return self::$known['launchTemplateIdDoesNotExist'] ??= new self('launchTemplateIdDoesNotExist');
    }

    public static function launchTemplateIdMalformed(): self
    {
        return self::$known['launchTemplateIdMalformed'] ??= new self('launchTemplateIdMalformed');
    }

    public static function launchTemplateNameDoesNotExist(): self
    {
        return self::$known['launchTemplateNameDoesNotExist'] ??= new self('launchTemplateNameDoesNotExist');
    }

    public static function launchTemplateNameMalformed(): self
    {
        return self::$known['launchTemplateNameMalformed'] ??= new self('launchTemplateNameMalformed');
    }

    public static function launchTemplateVersionDoesNotExist(): self
    {
        return self::$known['launchTemplateVersionDoesNotExist'] ??= new self('launchTemplateVersionDoesNotExist');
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
            'launchTemplateIdDoesNotExist' => self::$known['launchTemplateIdDoesNotExist'] ??= new self('launchTemplateIdDoesNotExist'),
            'launchTemplateIdMalformed' => self::$known['launchTemplateIdMalformed'] ??= new self('launchTemplateIdMalformed'),
            'launchTemplateNameDoesNotExist' => self::$known['launchTemplateNameDoesNotExist'] ??= new self('launchTemplateNameDoesNotExist'),
            'launchTemplateNameMalformed' => self::$known['launchTemplateNameMalformed'] ??= new self('launchTemplateNameMalformed'),
            'launchTemplateVersionDoesNotExist' => self::$known['launchTemplateVersionDoesNotExist'] ??= new self('launchTemplateVersionDoesNotExist'),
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
        return [self::launchTemplateIdDoesNotExist(), self::launchTemplateIdMalformed(), self::launchTemplateNameDoesNotExist(), self::launchTemplateNameMalformed(), self::launchTemplateVersionDoesNotExist(), self::unexpectedError()];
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
        return Schemas::launchTemplateErrorCode();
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
