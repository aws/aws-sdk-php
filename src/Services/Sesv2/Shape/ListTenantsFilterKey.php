<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>The filter key to use when listing tenants. This can be one of the following:</p>
         <ul>
            <li>
 
 * <p>
                  <code>TENANT_NAME_CONTAINS</code> – Filter by a substring of the tenant name.</p>
           
 * </li>
            <li>
               <p>
                  <code>SENDING_STATUS</code> – Filter by sending
 * status.</p>
            </li>
         </ul>
 */
final class ListTenantsFilterKey implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#ListTenantsFilterKey';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function tenantNameContains(): self
    {
        return self::$known['TENANT_NAME_CONTAINS'] ??= new self('TENANT_NAME_CONTAINS');
    }

    public static function sendingStatus(): self
    {
        return self::$known['SENDING_STATUS'] ??= new self('SENDING_STATUS');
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
            'TENANT_NAME_CONTAINS' => self::$known['TENANT_NAME_CONTAINS'] ??= new self('TENANT_NAME_CONTAINS'),
            'SENDING_STATUS' => self::$known['SENDING_STATUS'] ??= new self('SENDING_STATUS'),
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
        return [self::tenantNameContains(), self::sendingStatus()];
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
        return Schemas::listTenantsFilterKey();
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
