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

final class invalidAttestationDocumentReason implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sts#invalidAttestationDocumentReason';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function providerNotFound(): self
    {
        return self::$known['providerNotFound'] ??= new self('providerNotFound');
    }

    public static function cannotParse(): self
    {
        return self::$known['cannotParse'] ??= new self('cannotParse');
    }

    public static function duplicateKey(): self
    {
        return self::$known['duplicateKey'] ??= new self('duplicateKey');
    }

    public static function invalidKey(): self
    {
        return self::$known['invalidKey'] ??= new self('invalidKey');
    }

    public static function invalidValue(): self
    {
        return self::$known['invalidValue'] ??= new self('invalidValue');
    }

    public static function tooLarge(): self
    {
        return self::$known['tooLarge'] ??= new self('tooLarge');
    }

    public static function unexpectedAttestation(): self
    {
        return self::$known['unexpectedAttestation'] ??= new self('unexpectedAttestation');
    }

    public static function unresolvedTemplateVariable(): self
    {
        return self::$known['unresolvedTemplateVariable'] ??= new self('unresolvedTemplateVariable');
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
            'providerNotFound' => self::$known['providerNotFound'] ??= new self('providerNotFound'),
            'cannotParse' => self::$known['cannotParse'] ??= new self('cannotParse'),
            'duplicateKey' => self::$known['duplicateKey'] ??= new self('duplicateKey'),
            'invalidKey' => self::$known['invalidKey'] ??= new self('invalidKey'),
            'invalidValue' => self::$known['invalidValue'] ??= new self('invalidValue'),
            'tooLarge' => self::$known['tooLarge'] ??= new self('tooLarge'),
            'unexpectedAttestation' => self::$known['unexpectedAttestation'] ??= new self('unexpectedAttestation'),
            'unresolvedTemplateVariable' => self::$known['unresolvedTemplateVariable'] ??= new self('unresolvedTemplateVariable'),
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
        return [self::providerNotFound(), self::cannotParse(), self::duplicateKey(), self::invalidKey(), self::invalidValue(), self::tooLarge(), self::unexpectedAttestation(), self::unresolvedTemplateVariable()];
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
        return Schemas::invalidAttestationDocumentReason();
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
