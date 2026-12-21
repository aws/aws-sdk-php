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

final class FeatureType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#FeatureType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function rootCredentialsManagement(): self
    {
        return self::$known['RootCredentialsManagement'] ??= new self('RootCredentialsManagement');
    }

    public static function rootSessions(): self
    {
        return self::$known['RootSessions'] ??= new self('RootSessions');
    }

    public static function organizationIamResources(): self
    {
        return self::$known['OrganizationIamResources'] ??= new self('OrganizationIamResources');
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
            'RootCredentialsManagement' => self::$known['RootCredentialsManagement'] ??= new self('RootCredentialsManagement'),
            'RootSessions' => self::$known['RootSessions'] ??= new self('RootSessions'),
            'OrganizationIamResources' => self::$known['OrganizationIamResources'] ??= new self('OrganizationIamResources'),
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
        return [self::rootCredentialsManagement(), self::rootSessions(), self::organizationIamResources()];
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
        return Schemas::featureType();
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
