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
 * <p>The confidence level of SES that the email address meets the validation criteria:</p>
         <ul>
           
 * <li>
               <p>
                  <code>LOW</code> - Weak or no indication of the speciﬁc check (e.g., LOW
 * for IsRoleAddress means the email is less likely to be a role-based address).</p>
            </li>
            <li>

 * <p>
                  <code>MEDIUM</code> - Moderate indication of the speciﬁc check (e.g., MEDIUM for IsDisposable
 * means the email might be a disposable address).</p>
            </li>
            <li>
               <p>
           
 * <code>HIGH</code> - Strong indication of the speciﬁc check (e.g., HIGH for IsRandomInput means the email is very
 * likely randomly generated).</p>
            </li>
         </ul>
 */
final class EmailAddressInsightsConfidenceVerdict implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#EmailAddressInsightsConfidenceVerdict';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function low(): self
    {
        return self::$known['LOW'] ??= new self('LOW');
    }

    public static function medium(): self
    {
        return self::$known['MEDIUM'] ??= new self('MEDIUM');
    }

    public static function high(): self
    {
        return self::$known['HIGH'] ??= new self('HIGH');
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
            'LOW' => self::$known['LOW'] ??= new self('LOW'),
            'MEDIUM' => self::$known['MEDIUM'] ??= new self('MEDIUM'),
            'HIGH' => self::$known['HIGH'] ??= new self('HIGH'),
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
        return [self::low(), self::medium(), self::high()];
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
        return Schemas::emailAddressInsightsConfidenceVerdict();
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
