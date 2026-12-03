<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Shape;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * Supported language code for sending OTP message
 */
final class LanguageCodeString implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sns#LanguageCodeString';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function en_US(): self
    {
        return self::$known['en-US'] ??= new self('en-US');
    }

    public static function en_GB(): self
    {
        return self::$known['en-GB'] ??= new self('en-GB');
    }

    public static function es_419(): self
    {
        return self::$known['es-419'] ??= new self('es-419');
    }

    public static function es_ES(): self
    {
        return self::$known['es-ES'] ??= new self('es-ES');
    }

    public static function de_DE(): self
    {
        return self::$known['de-DE'] ??= new self('de-DE');
    }

    public static function fr_CA(): self
    {
        return self::$known['fr-CA'] ??= new self('fr-CA');
    }

    public static function fr_FR(): self
    {
        return self::$known['fr-FR'] ??= new self('fr-FR');
    }

    public static function it_IT(): self
    {
        return self::$known['it-IT'] ??= new self('it-IT');
    }

    public static function jp_JP(): self
    {
        return self::$known['ja-JP'] ??= new self('ja-JP');
    }

    public static function pt_BR(): self
    {
        return self::$known['pt-BR'] ??= new self('pt-BR');
    }

    public static function kr_KR(): self
    {
        return self::$known['kr-KR'] ??= new self('kr-KR');
    }

    public static function zh_CN(): self
    {
        return self::$known['zh-CN'] ??= new self('zh-CN');
    }

    public static function zh_TW(): self
    {
        return self::$known['zh-TW'] ??= new self('zh-TW');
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
            'en-US' => self::$known['en-US'] ??= new self('en-US'),
            'en-GB' => self::$known['en-GB'] ??= new self('en-GB'),
            'es-419' => self::$known['es-419'] ??= new self('es-419'),
            'es-ES' => self::$known['es-ES'] ??= new self('es-ES'),
            'de-DE' => self::$known['de-DE'] ??= new self('de-DE'),
            'fr-CA' => self::$known['fr-CA'] ??= new self('fr-CA'),
            'fr-FR' => self::$known['fr-FR'] ??= new self('fr-FR'),
            'it-IT' => self::$known['it-IT'] ??= new self('it-IT'),
            'ja-JP' => self::$known['ja-JP'] ??= new self('ja-JP'),
            'pt-BR' => self::$known['pt-BR'] ??= new self('pt-BR'),
            'kr-KR' => self::$known['kr-KR'] ??= new self('kr-KR'),
            'zh-CN' => self::$known['zh-CN'] ??= new self('zh-CN'),
            'zh-TW' => self::$known['zh-TW'] ??= new self('zh-TW'),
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
        return [self::en_US(), self::en_GB(), self::es_419(), self::es_ES(), self::de_DE(), self::fr_CA(), self::fr_FR(), self::it_IT(), self::jp_JP(), self::pt_BR(), self::kr_KR(), self::zh_CN(), self::zh_TW()];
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
        return Schemas::languageCodeString();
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
