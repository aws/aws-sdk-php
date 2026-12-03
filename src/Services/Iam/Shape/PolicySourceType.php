<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class PolicySourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#PolicySourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function user(): self
    {
        return self::$known['user'] ??= new self('user');
    }

    public static function group(): self
    {
        return self::$known['group'] ??= new self('group');
    }

    public static function role(): self
    {
        return self::$known['role'] ??= new self('role');
    }

    public static function awsManaged(): self
    {
        return self::$known['aws-managed'] ??= new self('aws-managed');
    }

    public static function userManaged(): self
    {
        return self::$known['user-managed'] ??= new self('user-managed');
    }

    public static function resource(): self
    {
        return self::$known['resource'] ??= new self('resource');
    }

    public static function none(): self
    {
        return self::$known['none'] ??= new self('none');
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
            'user' => self::$known['user'] ??= new self('user'),
            'group' => self::$known['group'] ??= new self('group'),
            'role' => self::$known['role'] ??= new self('role'),
            'aws-managed' => self::$known['aws-managed'] ??= new self('aws-managed'),
            'user-managed' => self::$known['user-managed'] ??= new self('user-managed'),
            'resource' => self::$known['resource'] ??= new self('resource'),
            'none' => self::$known['none'] ??= new self('none'),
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
        return [self::user(), self::group(), self::role(), self::awsManaged(), self::userManaged(), self::resource(), self::none()];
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
        return Schemas::policySourceType();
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
