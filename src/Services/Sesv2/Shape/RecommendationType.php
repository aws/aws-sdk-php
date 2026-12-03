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

final class RecommendationType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#RecommendationType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function dkim(): self
    {
        return self::$known['DKIM'] ??= new self('DKIM');
    }

    public static function dmarc(): self
    {
        return self::$known['DMARC'] ??= new self('DMARC');
    }

    public static function spf(): self
    {
        return self::$known['SPF'] ??= new self('SPF');
    }

    public static function bimi(): self
    {
        return self::$known['BIMI'] ??= new self('BIMI');
    }

    public static function complaint(): self
    {
        return self::$known['COMPLAINT'] ??= new self('COMPLAINT');
    }

    public static function bounce(): self
    {
        return self::$known['BOUNCE'] ??= new self('BOUNCE');
    }

    public static function feedback3p(): self
    {
        return self::$known['FEEDBACK_3P'] ??= new self('FEEDBACK_3P');
    }

    public static function ipListing(): self
    {
        return self::$known['IP_LISTING'] ??= new self('IP_LISTING');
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
            'DKIM' => self::$known['DKIM'] ??= new self('DKIM'),
            'DMARC' => self::$known['DMARC'] ??= new self('DMARC'),
            'SPF' => self::$known['SPF'] ??= new self('SPF'),
            'BIMI' => self::$known['BIMI'] ??= new self('BIMI'),
            'COMPLAINT' => self::$known['COMPLAINT'] ??= new self('COMPLAINT'),
            'BOUNCE' => self::$known['BOUNCE'] ??= new self('BOUNCE'),
            'FEEDBACK_3P' => self::$known['FEEDBACK_3P'] ??= new self('FEEDBACK_3P'),
            'IP_LISTING' => self::$known['IP_LISTING'] ??= new self('IP_LISTING'),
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
        return [self::dkim(), self::dmarc(), self::spf(), self::bimi(), self::complaint(), self::bounce(), self::feedback3p(), self::ipListing()];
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
        return Schemas::recommendationType();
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
