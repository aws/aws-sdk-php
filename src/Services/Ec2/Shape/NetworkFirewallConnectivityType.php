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

final class NetworkFirewallConnectivityType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkFirewallConnectivityType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function flexible(): self
    {
        return self::$known['flexible'] ??= new self('flexible');
    }

    public static function outbound_only(): self
    {
        return self::$known['outbound-only'] ??= new self('outbound-only');
    }

    public static function bidirectional(): self
    {
        return self::$known['bidirectional'] ??= new self('bidirectional');
    }

    public static function exclude(): self
    {
        return self::$known['exclude'] ??= new self('exclude');
    }

    public static function az_unsupported(): self
    {
        return self::$known['az-unsupported'] ??= new self('az-unsupported');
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
            'flexible' => self::$known['flexible'] ??= new self('flexible'),
            'outbound-only' => self::$known['outbound-only'] ??= new self('outbound-only'),
            'bidirectional' => self::$known['bidirectional'] ??= new self('bidirectional'),
            'exclude' => self::$known['exclude'] ??= new self('exclude'),
            'az-unsupported' => self::$known['az-unsupported'] ??= new self('az-unsupported'),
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
        return [self::flexible(), self::outbound_only(), self::bidirectional(), self::exclude(), self::az_unsupported()];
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
        return Schemas::networkFirewallConnectivityType();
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
