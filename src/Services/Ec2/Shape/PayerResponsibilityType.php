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

final class PayerResponsibilityType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#PayerResponsibilityType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function vpcEndpointAccount(): self
    {
        return self::$known['vpc-endpoint-account'] ??= new self('vpc-endpoint-account');
    }

    public static function resourceGatewayAccount(): self
    {
        return self::$known['resource-gateway-account'] ??= new self('resource-gateway-account');
    }

    public static function vpcEndpointServiceAccount(): self
    {
        return self::$known['vpc-endpoint-service-account'] ??= new self('vpc-endpoint-service-account');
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
            'vpc-endpoint-account' => self::$known['vpc-endpoint-account'] ??= new self('vpc-endpoint-account'),
            'resource-gateway-account' => self::$known['resource-gateway-account'] ??= new self('resource-gateway-account'),
            'vpc-endpoint-service-account' => self::$known['vpc-endpoint-service-account'] ??= new self('vpc-endpoint-service-account'),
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
        return [self::vpcEndpointAccount(), self::resourceGatewayAccount(), self::vpcEndpointServiceAccount()];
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
        return Schemas::payerResponsibilityType();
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
