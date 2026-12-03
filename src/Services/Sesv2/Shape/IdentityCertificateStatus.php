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
 * <p>The status of an S/MIME certificate that's associated with an email identity. The
            status can be one of
 * the following values:</p>
         <ul>
            <li>
               <p>
                 
 * <code>PROVISIONING</code> – The certificate association was created and
                    the certificate is
 * being prepared for use.</p>
            </li>
            <li>
               <p>
                 
 * <code>ACTIVE</code> – The certificate is ready to use for signing.</p>
            </li>
            <li>
         
 * <p>
                  <code>INACTIVE</code> – The certificate is no longer used 
                for signing.</p>
 
 * </li>
            <li>
               <p>
                  <code>DEPROVISIONING</code> – The certificate
 * association is being
                    cleaned up.</p>
            </li>
            <li>
               <p>
      
 * <code>FAILED</code> – The certificate couldn't be prepared for use, or
                    the certificate has
 * expired.</p>
            </li>
         </ul>
 */
final class IdentityCertificateStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#IdentityCertificateStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function provisioning(): self
    {
        return self::$known['PROVISIONING'] ??= new self('PROVISIONING');
    }

    public static function inactive(): self
    {
        return self::$known['INACTIVE'] ??= new self('INACTIVE');
    }

    public static function deprovisioning(): self
    {
        return self::$known['DEPROVISIONING'] ??= new self('DEPROVISIONING');
    }

    public static function active(): self
    {
        return self::$known['ACTIVE'] ??= new self('ACTIVE');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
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
            'PROVISIONING' => self::$known['PROVISIONING'] ??= new self('PROVISIONING'),
            'INACTIVE' => self::$known['INACTIVE'] ??= new self('INACTIVE'),
            'DEPROVISIONING' => self::$known['DEPROVISIONING'] ??= new self('DEPROVISIONING'),
            'ACTIVE' => self::$known['ACTIVE'] ??= new self('ACTIVE'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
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
        return [self::provisioning(), self::inactive(), self::deprovisioning(), self::active(), self::failed()];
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
        return Schemas::identityCertificateStatus();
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
