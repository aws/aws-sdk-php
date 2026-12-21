<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Shape;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class invalidWorkloadIdentityConfigurationReason implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sts#invalidWorkloadIdentityConfigurationReason';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function unrenderableTemplate(): self
    {
        return self::$known['unrenderableTemplate'] ??= new self('unrenderableTemplate');
    }

    public static function identifierTooLarge(): self
    {
        return self::$known['identifierTooLarge'] ??= new self('identifierTooLarge');
    }

    public static function caseOnlyDuplicateTagKeys(): self
    {
        return self::$known['caseOnlyDuplicateTagKeys'] ??= new self('caseOnlyDuplicateTagKeys');
    }

    public static function unsupportedTagKeyCharacters(): self
    {
        return self::$known['unsupportedTagKeyCharacters'] ??= new self('unsupportedTagKeyCharacters');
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
            'unrenderableTemplate' => self::$known['unrenderableTemplate'] ??= new self('unrenderableTemplate'),
            'identifierTooLarge' => self::$known['identifierTooLarge'] ??= new self('identifierTooLarge'),
            'caseOnlyDuplicateTagKeys' => self::$known['caseOnlyDuplicateTagKeys'] ??= new self('caseOnlyDuplicateTagKeys'),
            'unsupportedTagKeyCharacters' => self::$known['unsupportedTagKeyCharacters'] ??= new self('unsupportedTagKeyCharacters'),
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
        return [self::unrenderableTemplate(), self::identifierTooLarge(), self::caseOnlyDuplicateTagKeys(), self::unsupportedTagKeyCharacters()];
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
        return Schemas::invalidWorkloadIdentityConfigurationReason();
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
