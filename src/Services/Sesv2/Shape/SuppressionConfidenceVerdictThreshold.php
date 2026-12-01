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
 * <p>The confidence level threshold for suppression validation:</p>
         <ul>
            <li>
               <p>
 
 * <code>MEDIUM</code> – Allows emails to be sent to addresses with medium or high delivery likelihood.</p>
          
 * </li>
            <li>
               <p>
                  <code>HIGH</code> – Allows emails to be sent only to
 * addresses with high delivery likelihood.</p>
            </li>
            <li>
               <p>
                 
 * <code>MANAGED</code> – Managed confidence threshold where Amazon SES automatically determines the appropriate
 * level.</p>
            </li>
         </ul>
 */
final class SuppressionConfidenceVerdictThreshold implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressionConfidenceVerdictThreshold';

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
        return Schemas::suppressionConfidenceVerdictThreshold();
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
