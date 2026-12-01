<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class TransitGatewayMeteringPayerType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayMeteringPayerType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function source_attachment_owner(): self
    {
        return self::$known['source-attachment-owner'] ??= new self('source-attachment-owner');
    }

    public static function destination_attachment_owner(): self
    {
        return self::$known['destination-attachment-owner'] ??= new self('destination-attachment-owner');
    }

    public static function transit_gateway_owner(): self
    {
        return self::$known['transit-gateway-owner'] ??= new self('transit-gateway-owner');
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
            'source-attachment-owner' => self::$known['source-attachment-owner'] ??= new self('source-attachment-owner'),
            'destination-attachment-owner' => self::$known['destination-attachment-owner'] ??= new self('destination-attachment-owner'),
            'transit-gateway-owner' => self::$known['transit-gateway-owner'] ??= new self('transit-gateway-owner'),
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
        return [self::source_attachment_owner(), self::destination_attachment_owner(), self::transit_gateway_owner()];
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
        return Schemas::transitGatewayMeteringPayerType();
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
