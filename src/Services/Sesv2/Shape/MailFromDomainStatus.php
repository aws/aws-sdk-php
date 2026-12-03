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
 * <p>The status of the MAIL FROM domain. This status can have the following values:</p>
         <ul>
            <li>

 * <p>
                  <code>PENDING</code> – Amazon SES hasn't started searching for the MX record
                
 * yet.</p>
            </li>
            <li>
               <p>
                  <code>SUCCESS</code> – Amazon SES
 * detected the required MX record for the
                    MAIL FROM domain.</p>
            </li>
            <li>

 * <p>
                  <code>FAILED</code> – Amazon SES can't find the required MX record, or the
                  
 * record no longer exists.</p>
            </li>
            <li>
               <p>
                 
 * <code>TEMPORARY_FAILURE</code> – A temporary issue occurred, which
                    prevented Amazon SES from
 * determining the status of the MAIL FROM domain.</p>
            </li>
         </ul>
 */
final class MailFromDomainStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#MailFromDomainStatus';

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
        return [self::pending(), self::success(), self::failed(), self::temporaryFailure()];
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
        return Schemas::mailFromDomainStatus();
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
