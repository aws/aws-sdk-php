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
 * <p>The <code>BatchGetMetricDataQuery</code> dimension name. This can be one of the following:</p>
         <ul>
     
 * <li>
               <p>
                  <code>EMAIL_IDENTITY</code> – The email identity used when sending
 * messages.</p>
            </li>
            <li>
               <p>
                  <code>CONFIGURATION_SET</code>
 * – The configuration set used when sending messages
                    (if one was used).</p>
            </li>
   
 * <li>
               <p>
                  <code>ISP</code> – The recipient ISP (e.g. <code>Gmail</code>,
 * <code>Yahoo</code>,
                    etc.).</p>
            </li>
            <li>
               <p>
            
 * <code>TENANT_NAME</code> – The name of the tenant used when sending messages
                    (if one was
 * used).</p>
            </li>
         </ul>
 */
final class MetricDimensionName implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#MetricDimensionName';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function emailIdentity(): self
    {
        return self::$known['EMAIL_IDENTITY'] ??= new self('EMAIL_IDENTITY');
    }

    public static function configurationSet(): self
    {
        return self::$known['CONFIGURATION_SET'] ??= new self('CONFIGURATION_SET');
    }

    public static function isp(): self
    {
        return self::$known['ISP'] ??= new self('ISP');
    }

    public static function tenantName(): self
    {
        return self::$known['TENANT_NAME'] ??= new self('TENANT_NAME');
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
            'EMAIL_IDENTITY' => self::$known['EMAIL_IDENTITY'] ??= new self('EMAIL_IDENTITY'),
            'CONFIGURATION_SET' => self::$known['CONFIGURATION_SET'] ??= new self('CONFIGURATION_SET'),
            'ISP' => self::$known['ISP'] ??= new self('ISP'),
            'TENANT_NAME' => self::$known['TENANT_NAME'] ??= new self('TENANT_NAME'),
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
        return [self::emailIdentity(), self::configurationSet(), self::isp(), self::tenantName()];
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
        return Schemas::metricDimensionName();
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
