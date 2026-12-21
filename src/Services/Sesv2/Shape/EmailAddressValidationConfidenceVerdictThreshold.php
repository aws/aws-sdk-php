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
 * <p>The lowest email address validation confidence for which Amazon SES imports a
            contact:</p>
        
 * <ul>
            <li>
               <p>
                  <code>MEDIUM</code> – Imports contacts whose addresses
 * have medium or
                    high delivery likelihood.</p>
            </li>
            <li>
              
 * <p>
                  <code>HIGH</code> – Imports only contacts whose addresses have high
                   
 * delivery likelihood.</p>
            </li>
            <li>
               <p>
                  <code>MANAGED</code>
 * – Amazon SES manages the threshold. Amazon SES imports
                    contacts whose addresses have medium or
 * high delivery likelihood, the same as
                    <code>MEDIUM</code>.</p>
            </li>
         </ul>
 */
final class EmailAddressValidationConfidenceVerdictThreshold implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#EmailAddressValidationConfidenceVerdictThreshold';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function medium(): self
    {
        return self::$known['MEDIUM'] ??= new self('MEDIUM');
    }

    public static function high(): self
    {
        return self::$known['HIGH'] ??= new self('HIGH');
    }

    public static function managed(): self
    {
        return self::$known['MANAGED'] ??= new self('MANAGED');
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
            'MEDIUM' => self::$known['MEDIUM'] ??= new self('MEDIUM'),
            'HIGH' => self::$known['HIGH'] ??= new self('HIGH'),
            'MANAGED' => self::$known['MANAGED'] ??= new self('MANAGED'),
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
        return [self::medium(), self::high(), self::managed()];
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
        return Schemas::emailAddressValidationConfidenceVerdictThreshold();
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
