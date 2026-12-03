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

/**
 * <p>The policy usage type that indicates whether the policy is used as a permissions policy
         or as the
 * permissions boundary for an entity.</p>
         <p>For more information about permissions boundaries, see <a
 * href="https://docs.aws.amazon.com/IAM/latest/UserGuide/access_policies_boundaries.html">Permissions boundaries for
 * IAM
            identities </a> in the <i>IAM User Guide</i>.</p>
 */
final class PolicyUsageType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#PolicyUsageType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function permissionsPolicy(): self
    {
        return self::$known['PermissionsPolicy'] ??= new self('PermissionsPolicy');
    }

    public static function permissionsBoundary(): self
    {
        return self::$known['PermissionsBoundary'] ??= new self('PermissionsBoundary');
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
            'PermissionsPolicy' => self::$known['PermissionsPolicy'] ??= new self('PermissionsPolicy'),
            'PermissionsBoundary' => self::$known['PermissionsBoundary'] ??= new self('PermissionsBoundary'),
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
        return [self::permissionsPolicy(), self::permissionsBoundary()];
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
        return Schemas::policyUsageType();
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
