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
 * <p>The filter key to use when listing email identities. This can be one of the
            following:</p>
        
 * <ul>
            <li>
               <p>
                  <code>IDENTITY_NAME_CONTAINS</code> – Filter by a
 * substring of the identity name.</p>
            </li>
            <li>
               <p>
                 
 * <code>IDENTITY_TYPE</code> – Filter by identity type.</p>
            </li>
            <li>
               <p>
   
 * <code>VERIFICATION_STATUS</code> – Filter by verification status.</p>
            </li>
         </ul>
 */
final class IdentityFilterKey implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#IdentityFilterKey';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function identityNameContains(): self
    {
        return self::$known['IDENTITY_NAME_CONTAINS'] ??= new self('IDENTITY_NAME_CONTAINS');
    }

    public static function identityType(): self
    {
        return self::$known['IDENTITY_TYPE'] ??= new self('IDENTITY_TYPE');
    }

    public static function verificationStatus(): self
    {
        return self::$known['VERIFICATION_STATUS'] ??= new self('VERIFICATION_STATUS');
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
            'IDENTITY_NAME_CONTAINS' => self::$known['IDENTITY_NAME_CONTAINS'] ??= new self('IDENTITY_NAME_CONTAINS'),
            'IDENTITY_TYPE' => self::$known['IDENTITY_TYPE'] ??= new self('IDENTITY_TYPE'),
            'VERIFICATION_STATUS' => self::$known['VERIFICATION_STATUS'] ??= new self('VERIFICATION_STATUS'),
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
        return [self::identityNameContains(), self::identityType(), self::verificationStatus()];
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
        return Schemas::identityFilterKey();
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
