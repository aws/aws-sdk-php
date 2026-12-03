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
 * <p>The DKIM authentication status of the identity. The status can be one of the
            following:</p>
        
 * <ul>
            <li>
               <p>
                  <code>PENDING</code> – The verification process was
 * initiated, but Amazon SES
                    hasn't yet detected the DKIM records in the DNS configuration for the
 
 * domain.</p>
            </li>
            <li>
               <p>
                  <code>SUCCESS</code> – The
 * verification process completed
                    successfully.</p>
            </li>
            <li>
             
 * <p>
                  <code>FAILED</code> – The verification process failed. This typically
                   
 * occurs when Amazon SES fails to find the DKIM records in the DNS configuration of the
                   
 * domain.</p>
            </li>
            <li>
               <p>
                  <code>TEMPORARY_FAILURE</code>
 * – A temporary issue is preventing Amazon SES
                    from determining the DKIM authentication status of
 * the domain.</p>
            </li>
            <li>
               <p>
                  <code>NOT_STARTED</code> –
 * The DKIM verification process hasn't been
                    initiated for the domain.</p>
            </li>
       
 * </ul>
 */
final class DkimStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#DkimStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending(): self
    {
        return self::$known['PENDING'] ??= new self('PENDING');
    }

    public static function success(): self
    {
        return self::$known['SUCCESS'] ??= new self('SUCCESS');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
    }

    public static function temporaryFailure(): self
    {
        return self::$known['TEMPORARY_FAILURE'] ??= new self('TEMPORARY_FAILURE');
    }

    public static function notStarted(): self
    {
        return self::$known['NOT_STARTED'] ??= new self('NOT_STARTED');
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
            'PENDING' => self::$known['PENDING'] ??= new self('PENDING'),
            'SUCCESS' => self::$known['SUCCESS'] ??= new self('SUCCESS'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
            'TEMPORARY_FAILURE' => self::$known['TEMPORARY_FAILURE'] ??= new self('TEMPORARY_FAILURE'),
            'NOT_STARTED' => self::$known['NOT_STARTED'] ??= new self('NOT_STARTED'),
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
        return [self::pending(), self::success(), self::failed(), self::temporaryFailure(), self::notStarted()];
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
        return Schemas::dkimStatus();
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
