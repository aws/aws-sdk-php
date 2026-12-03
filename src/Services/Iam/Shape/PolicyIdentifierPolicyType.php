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

final class PolicyIdentifierPolicyType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#PolicyIdentifierPolicyType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function inline(): self
    {
        return self::$known['inline'] ??= new self('inline');
    }

    public static function awsManaged(): self
    {
        return self::$known['aws-managed'] ??= new self('aws-managed');
    }

    public static function userManaged(): self
    {
        return self::$known['user-managed'] ??= new self('user-managed');
    }

    public static function permissionBoundary(): self
    {
        return self::$known['permission-boundary'] ??= new self('permission-boundary');
    }

    public static function scp(): self
    {
        return self::$known['scp'] ??= new self('scp');
    }

    public static function rcp(): self
    {
        return self::$known['rcp'] ??= new self('rcp');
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
            'inline' => self::$known['inline'] ??= new self('inline'),
            'aws-managed' => self::$known['aws-managed'] ??= new self('aws-managed'),
            'user-managed' => self::$known['user-managed'] ??= new self('user-managed'),
            'permission-boundary' => self::$known['permission-boundary'] ??= new self('permission-boundary'),
            'scp' => self::$known['scp'] ??= new self('scp'),
            'rcp' => self::$known['rcp'] ??= new self('rcp'),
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
        return [self::inline(), self::awsManaged(), self::userManaged(), self::permissionBoundary(), self::scp(), self::rcp()];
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
        return Schemas::policyIdentifierPolicyType();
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
