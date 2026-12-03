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

final class sortKeyType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#sortKeyType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function serviceNamespaceAscending(): self
    {
        return self::$known['SERVICE_NAMESPACE_ASCENDING'] ??= new self('SERVICE_NAMESPACE_ASCENDING');
    }

    public static function serviceNamespaceDescending(): self
    {
        return self::$known['SERVICE_NAMESPACE_DESCENDING'] ??= new self('SERVICE_NAMESPACE_DESCENDING');
    }

    public static function lastAuthenticatedTimeAscending(): self
    {
        return self::$known['LAST_AUTHENTICATED_TIME_ASCENDING'] ??= new self('LAST_AUTHENTICATED_TIME_ASCENDING');
    }

    public static function lastAuthenticatedTimeDescending(): self
    {
        return self::$known['LAST_AUTHENTICATED_TIME_DESCENDING'] ??= new self('LAST_AUTHENTICATED_TIME_DESCENDING');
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
            'SERVICE_NAMESPACE_ASCENDING' => self::$known['SERVICE_NAMESPACE_ASCENDING'] ??= new self('SERVICE_NAMESPACE_ASCENDING'),
            'SERVICE_NAMESPACE_DESCENDING' => self::$known['SERVICE_NAMESPACE_DESCENDING'] ??= new self('SERVICE_NAMESPACE_DESCENDING'),
            'LAST_AUTHENTICATED_TIME_ASCENDING' => self::$known['LAST_AUTHENTICATED_TIME_ASCENDING'] ??= new self('LAST_AUTHENTICATED_TIME_ASCENDING'),
            'LAST_AUTHENTICATED_TIME_DESCENDING' => self::$known['LAST_AUTHENTICATED_TIME_DESCENDING'] ??= new self('LAST_AUTHENTICATED_TIME_DESCENDING'),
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
        return [self::serviceNamespaceAscending(), self::serviceNamespaceDescending(), self::lastAuthenticatedTimeAscending(), self::lastAuthenticatedTimeDescending()];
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
        return Schemas::sortKeyType();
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
