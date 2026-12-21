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
 * <p>The <code>ListRecommendations</code> filter type. This can be one of the following:</p>
         <ul>
           
 * <li>
               <p>
                  <code>TYPE</code> – The recommendation type, with values like
 * <code>DKIM</code>,
                    <code>SPF</code>, <code>DMARC</code>, <code>BIMI</code>, or
 * <code>COMPLAINT</code>.</p>
            </li>
            <li>
               <p>
                 
 * <code>IMPACT</code> – The impact of the recommendation on your sending,
                    such as
 * <code>HIGH</code> or <code>LOW</code>.</p>
            </li>
            <li>
               <p>
                 
 * <code>STATUS</code> – The status of the recommendation, such as
                    <code>OPEN</code> or
 * <code>FIXED</code>.</p>
            </li>
            <li>
               <p>
                 
 * <code>RESOURCE_ARN</code> – The resource affected by the recommendation,
                    with values like
 * <code>arn:aws:ses:us-east-1:123456789012:identity/example.com</code>.</p>
            </li>
            <li>
        
 * <p>
                  <code>VITAL</code> – The deliverability category that the recommendation concerns.
          
 * The categories are <code>READINESS</code>, <code>DELIVERY</code>, and
                   
 * <code>ENGAGEMENT</code>.</p>
            </li>
         </ul>
 */
final class ListRecommendationsFilterKey implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#ListRecommendationsFilterKey';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function type(): self
    {
        return self::$known['TYPE'] ??= new self('TYPE');
    }

    public static function impact(): self
    {
        return self::$known['IMPACT'] ??= new self('IMPACT');
    }

    public static function status(): self
    {
        return self::$known['STATUS'] ??= new self('STATUS');
    }

    public static function resourceArn(): self
    {
        return self::$known['RESOURCE_ARN'] ??= new self('RESOURCE_ARN');
    }

    public static function vital(): self
    {
        return self::$known['VITAL'] ??= new self('VITAL');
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
            'TYPE' => self::$known['TYPE'] ??= new self('TYPE'),
            'IMPACT' => self::$known['IMPACT'] ??= new self('IMPACT'),
            'STATUS' => self::$known['STATUS'] ??= new self('STATUS'),
            'RESOURCE_ARN' => self::$known['RESOURCE_ARN'] ??= new self('RESOURCE_ARN'),
            'VITAL' => self::$known['VITAL'] ??= new self('VITAL'),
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
        return [self::type(), self::impact(), self::status(), self::resourceArn(), self::vital()];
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
        return Schemas::listRecommendationsFilterKey();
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
