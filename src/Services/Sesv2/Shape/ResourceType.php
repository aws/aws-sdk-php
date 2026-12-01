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
 * <p>The type of resource that can be associated with a tenant. Can be one of the following:</p>
         <ul>
        
 * <li>
               <p>
                  <code>EMAIL_IDENTITY</code> - An email address or domain that you use to
 * send email.</p>
            </li>
            <li>
               <p>
                 
 * <code>CONFIGURATION_SET</code> - A set of rules that you can apply to emails you send.</p>
            </li>
        
 * <li>
               <p>
                  <code>EMAIL_TEMPLATE</code> - A template that defines the content of an
 * email message.</p>
            </li>
         </ul>
 */
final class ResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#ResourceType';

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

    public static function emailTemplate(): self
    {
        return self::$known['EMAIL_TEMPLATE'] ??= new self('EMAIL_TEMPLATE');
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
            'EMAIL_TEMPLATE' => self::$known['EMAIL_TEMPLATE'] ??= new self('EMAIL_TEMPLATE'),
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
        return [self::emailIdentity(), self::configurationSet(), self::emailTemplate()];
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
        return Schemas::resourceType();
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
