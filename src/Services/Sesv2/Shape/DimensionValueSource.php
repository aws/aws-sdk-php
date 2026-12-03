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
 * <p>The location where the Amazon SES API v2 finds the value of a dimension to publish to Amazon CloudWatch. To
      
 * use the message tags that you specify using an <code>X-SES-MESSAGE-TAGS</code> header or
            a parameter to
 * the <code>SendEmail</code> or <code>SendBulkEmail</code> operation, choose
                <code>MESSAGE_TAG</code>.
 * To use your own email headers, choose
                <code>EMAIL_HEADER</code>. To use link tags, choose
 * <code>LINK_TAG</code>.</p>
 */
final class DimensionValueSource implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#DimensionValueSource';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function messageTag(): self
    {
        return self::$known['MESSAGE_TAG'] ??= new self('MESSAGE_TAG');
    }

    public static function emailHeader(): self
    {
        return self::$known['EMAIL_HEADER'] ??= new self('EMAIL_HEADER');
    }

    public static function linkTag(): self
    {
        return self::$known['LINK_TAG'] ??= new self('LINK_TAG');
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
            'MESSAGE_TAG' => self::$known['MESSAGE_TAG'] ??= new self('MESSAGE_TAG'),
            'EMAIL_HEADER' => self::$known['EMAIL_HEADER'] ??= new self('EMAIL_HEADER'),
            'LINK_TAG' => self::$known['LINK_TAG'] ??= new self('LINK_TAG'),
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
        return [self::messageTag(), self::emailHeader(), self::linkTag()];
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
        return Schemas::dimensionValueSource();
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
