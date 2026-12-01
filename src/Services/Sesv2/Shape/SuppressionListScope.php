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
 * <p>The suppression scope that determines which suppression list Amazon SES uses. Can be one of the
           
 * following:</p>
         <ul>
            <li>
               <p>
                  <code>TENANT</code> – Use the
 * tenant's own suppression list.</p>
            </li>
            <li>
               <p>
                 
 * <code>ACCOUNT</code> – Use the account-level suppression list.</p>
            </li>
         </ul>
 */
final class SuppressionListScope implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressionListScope';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function account(): self
    {
        return self::$known['ACCOUNT'] ??= new self('ACCOUNT');
    }

    public static function tenant(): self
    {
        return self::$known['TENANT'] ??= new self('TENANT');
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
            'ACCOUNT' => self::$known['ACCOUNT'] ??= new self('ACCOUNT'),
            'TENANT' => self::$known['TENANT'] ??= new self('TENANT'),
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
        return [self::account(), self::tenant()];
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
        return Schemas::suppressionListScope();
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
