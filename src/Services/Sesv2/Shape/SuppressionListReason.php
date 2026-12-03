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
 * <p>The reason that the address was added to the suppression list for your account or for
            a specific
 * tenant. The value can be one of the following:</p>
         <ul>
            <li>
               <p>
                
 * <code>COMPLAINT</code> – Amazon SES added an email address to the suppression
                    list for your
 * account or for a specific tenant because a message sent to that
                    address results in a
 * complaint.</p>
            </li>
            <li>
               <p>
                  <code>BOUNCE</code> – Amazon
 * SES added an email address to the suppression
                    list for your account or for a specific tenant
 * because a message sent to that
                    address results in a hard bounce.</p>
            </li>
        
 * </ul>
 */
final class SuppressionListReason implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressionListReason';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function bounce(): self
    {
        return self::$known['BOUNCE'] ??= new self('BOUNCE');
    }

    public static function complaint(): self
    {
        return self::$known['COMPLAINT'] ??= new self('COMPLAINT');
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
            'BOUNCE' => self::$known['BOUNCE'] ??= new self('BOUNCE'),
            'COMPLAINT' => self::$known['COMPLAINT'] ??= new self('COMPLAINT'),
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
        return [self::bounce(), self::complaint()];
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
        return Schemas::suppressionListReason();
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
