<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>The mode of a policy association. Valid values:</p>
         <ul>
            <li>
               <p>
            
 * <code>direct</code> - The policy is associated with specific resources by resource ID.</p>
            </li>
        
 * <li>
               <p>
                  <code>scope</code> - The policy is associated with a scope of
 * resources.</p>
            </li>
         </ul>
 */
final class FlexCostAllocationAssociationMode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationAssociationMode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function direct(): self
    {
        return self::$known['direct'] ??= new self('direct');
    }

    public static function scope(): self
    {
        return self::$known['scope'] ??= new self('scope');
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
            'direct' => self::$known['direct'] ??= new self('direct'),
            'scope' => self::$known['scope'] ??= new self('scope'),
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
        return [self::direct(), self::scope()];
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
        return Schemas::flexCostAllocationAssociationMode();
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
