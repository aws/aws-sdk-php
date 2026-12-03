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
 * <p>The action to take if the required MX record can't be found when you send an email.
            When you set this
 * value to <code>USE_DEFAULT_VALUE</code>, the mail is sent using
                <i>amazonses.com</i> as the MAIL FROM
 * domain. When you set this value
            to <code>REJECT_MESSAGE</code>, the Amazon SES API v2 returns a
         
 * <code>MailFromDomainNotVerifiedException</code> error, and doesn't attempt to deliver the
            email.</p>
    
 * <p>These behaviors are taken when the custom MAIL FROM domain configuration is in the
               
 * <code>PENDING</code>, <code>FAILED</code>, and <code>TEMPORARY_FAILURE</code>
            states.</p>
 */
final class BehaviorOnMxFailure implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#BehaviorOnMxFailure';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function useDefaultValue(): self
    {
        return self::$known['USE_DEFAULT_VALUE'] ??= new self('USE_DEFAULT_VALUE');
    }

    public static function rejectMessage(): self
    {
        return self::$known['REJECT_MESSAGE'] ??= new self('REJECT_MESSAGE');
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
            'USE_DEFAULT_VALUE' => self::$known['USE_DEFAULT_VALUE'] ??= new self('USE_DEFAULT_VALUE'),
            'REJECT_MESSAGE' => self::$known['REJECT_MESSAGE'] ??= new self('REJECT_MESSAGE'),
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
        return [self::useDefaultValue(), self::rejectMessage()];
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
        return Schemas::behaviorOnMxFailure();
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
