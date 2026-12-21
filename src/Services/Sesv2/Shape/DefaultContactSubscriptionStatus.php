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
 * <p>The default subscription status of a contact. It determines the subscription status of
            the contact for
 * a topic whose <code>SubscriptionManagement</code> is
            <code>ENABLED</code> and for which the contact has
 * no explicit preference. It also
            determines whether an email whose <code>ListManagementOptions</code>
 * names the contact
            list and no topic reaches the contact.</p>
         <ul>
            <li>
             
 * <p>
                  <code>INHERIT</code> – The <code>DefaultSubscriptionStatus</code> of
                    the
 * topic applies, and an email that names no topic reaches the
                    contact.</p>
            </li>
      
 * <li>
               <p>
                  <code>OPT_OUT</code> – Only explicit opt-ins count. A topic for which
   
 * the contact has no explicit preference is treated as <code>OPT_OUT</code>, an
                    email that names no
 * topic doesn't reach the contact, and
                    <code>TopicDefaultPreferences</code> is empty.</p>
         
 * </li>
         </ul>
         <p>
            <code>UnsubscribeAll</code> and explicit topic preferences apply with
 * either value.
            For emails on a topic whose <code>SubscriptionManagement</code> is
           
 * <code>DISABLED</code>, Amazon SES doesn't check this value. Sending an email never changes
            this value.
 * The <code>TopicFilter</code> of <code>ListContacts</code> doesn't use this
            value.</p>
         <p>A
 * contact that Amazon SES adds to a contact list from an email on a topic whose
           
 * <code>SubscriptionManagement</code> is <code>DISABLED</code> has the value
            <code>OPT_OUT</code>. Amazon
 * SES deletes that contact at its
            <code>ContactExpiryTime</code>, unless you set the value to
 * <code>INHERIT</code> or the
            contact opts in to a topic.</p>
 */
final class DefaultContactSubscriptionStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#DefaultContactSubscriptionStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function inherit(): self
    {
        return self::$known['INHERIT'] ??= new self('INHERIT');
    }

    public static function optOut(): self
    {
        return self::$known['OPT_OUT'] ??= new self('OPT_OUT');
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
            'INHERIT' => self::$known['INHERIT'] ??= new self('INHERIT'),
            'OPT_OUT' => self::$known['OPT_OUT'] ??= new self('OPT_OUT'),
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
        return [self::inherit(), self::optOut()];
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
        return Schemas::defaultContactSubscriptionStatus();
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
