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

final class AttachmentContentTransferEncoding implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#AttachmentContentTransferEncoding';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function base64(): self
    {
        return self::$known['BASE64'] ??= new self('BASE64');
    }

    public static function quotedPrintable(): self
    {
        return self::$known['QUOTED_PRINTABLE'] ??= new self('QUOTED_PRINTABLE');
    }

    public static function sevenBit(): self
    {
        return self::$known['SEVEN_BIT'] ??= new self('SEVEN_BIT');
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
            'BASE64' => self::$known['BASE64'] ??= new self('BASE64'),
            'QUOTED_PRINTABLE' => self::$known['QUOTED_PRINTABLE'] ??= new self('QUOTED_PRINTABLE'),
            'SEVEN_BIT' => self::$known['SEVEN_BIT'] ??= new self('SEVEN_BIT'),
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
        return [self::base64(), self::quotedPrintable(), self::sevenBit()];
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
        return Schemas::attachmentContentTransferEncoding();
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
