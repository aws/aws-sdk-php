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
 * <p>The status of the multi-region endpoint (global-endpoint).</p>
         <ul>
            <li>
               <p>
 
 * <code>CREATING</code> – The resource is being provisioned.</p>
            </li>
            <li>
              
 * <p>
                  <code>READY</code> – The resource is ready to use.</p>
            </li>
            <li>
   
 * <p>
                  <code>FAILED</code> – The resource failed to be provisioned.</p>
            </li>
          
 * <li>
               <p>
                  <code>DELETING</code> – The resource is being deleted as requested.</p>
 
 * </li>
         </ul>
 */
final class Status implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#Status';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function creating(): self
    {
        return self::$known['CREATING'] ??= new self('CREATING');
    }

    public static function ready(): self
    {
        return self::$known['READY'] ??= new self('READY');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
    }

    public static function deleting(): self
    {
        return self::$known['DELETING'] ??= new self('DELETING');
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
            'CREATING' => self::$known['CREATING'] ??= new self('CREATING'),
            'READY' => self::$known['READY'] ??= new self('READY'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
            'DELETING' => self::$known['DELETING'] ??= new self('DELETING'),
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
        return [self::creating(), self::ready(), self::failed(), self::deleting()];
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
        return Schemas::status();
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
