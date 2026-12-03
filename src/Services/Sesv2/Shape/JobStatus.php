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
 * <p>The status of a job.</p>
         <ul>
            <li>
               <p>
                  <code>CREATED</code>
 * – Job has just been created.</p>
            </li>
            <li>
               <p>
                 
 * <code>PROCESSING</code> – Job is processing.</p>
            </li>
            <li>
               <p>
            
 * <code>COMPLETED</code> – Job has completed processing successfully.</p>
            </li>
            <li>
        
 * <p>
                  <code>FAILED</code> – An error occurred during processing.</p>
            </li>
           
 * <li>
               <p>
                  <code>CANCELLED</code> – Job has been canceled.</p>
            </li>
   
 * </ul>
 */
final class JobStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#JobStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function created(): self
    {
        return self::$known['CREATED'] ??= new self('CREATED');
    }

    public static function processing(): self
    {
        return self::$known['PROCESSING'] ??= new self('PROCESSING');
    }

    public static function completed(): self
    {
        return self::$known['COMPLETED'] ??= new self('COMPLETED');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
    }

    public static function cancelled(): self
    {
        return self::$known['CANCELLED'] ??= new self('CANCELLED');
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
            'CREATED' => self::$known['CREATED'] ??= new self('CREATED'),
            'PROCESSING' => self::$known['PROCESSING'] ??= new self('PROCESSING'),
            'COMPLETED' => self::$known['COMPLETED'] ??= new self('COMPLETED'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
            'CANCELLED' => self::$known['CANCELLED'] ??= new self('CANCELLED'),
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
        return [self::created(), self::processing(), self::completed(), self::failed(), self::cancelled()];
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
        return Schemas::jobStatus();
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
