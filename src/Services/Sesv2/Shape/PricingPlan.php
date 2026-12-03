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
 * <p>Identifies an Amazon SES pricing plan. See
            <code>PutAccountPricingAttributesRequest$Plan</code> for
 * the list of supported values and
            their meanings.</p>
 */
final class PricingPlan implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#PricingPlan';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function none(): self
    {
        return self::$known['NONE'] ??= new self('NONE');
    }

    public static function essentials(): self
    {
        return self::$known['ESSENTIALS'] ??= new self('ESSENTIALS');
    }

    public static function pro(): self
    {
        return self::$known['PRO'] ??= new self('PRO');
    }

    public static function enterprise(): self
    {
        return self::$known['ENTERPRISE'] ??= new self('ENTERPRISE');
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
            'NONE' => self::$known['NONE'] ??= new self('NONE'),
            'ESSENTIALS' => self::$known['ESSENTIALS'] ??= new self('ESSENTIALS'),
            'PRO' => self::$known['PRO'] ??= new self('PRO'),
            'ENTERPRISE' => self::$known['ENTERPRISE'] ??= new self('ENTERPRISE'),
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
        return [self::none(), self::essentials(), self::pro(), self::enterprise()];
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
        return Schemas::pricingPlan();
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
