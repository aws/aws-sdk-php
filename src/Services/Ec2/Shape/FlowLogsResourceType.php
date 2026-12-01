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

final class FlowLogsResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#FlowLogsResourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function vpc(): self
    {
        return self::$known['VPC'] ??= new self('VPC');
    }

    public static function subnet(): self
    {
        return self::$known['Subnet'] ??= new self('Subnet');
    }

    public static function networkInterface(): self
    {
        return self::$known['NetworkInterface'] ??= new self('NetworkInterface');
    }

    public static function transitGateway(): self
    {
        return self::$known['TransitGateway'] ??= new self('TransitGateway');
    }

    public static function transitGatewayAttachment(): self
    {
        return self::$known['TransitGatewayAttachment'] ??= new self('TransitGatewayAttachment');
    }

    public static function regionalNatGateway(): self
    {
        return self::$known['RegionalNatGateway'] ??= new self('RegionalNatGateway');
    }

    public static function coreNetwork(): self
    {
        return self::$known['CoreNetwork'] ??= new self('CoreNetwork');
    }

    public static function coreNetworkEdge(): self
    {
        return self::$known['CoreNetworkEdge'] ??= new self('CoreNetworkEdge');
    }

    public static function coreNetworkAttachment(): self
    {
        return self::$known['CoreNetworkAttachment'] ??= new self('CoreNetworkAttachment');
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
            'VPC' => self::$known['VPC'] ??= new self('VPC'),
            'Subnet' => self::$known['Subnet'] ??= new self('Subnet'),
            'NetworkInterface' => self::$known['NetworkInterface'] ??= new self('NetworkInterface'),
            'TransitGateway' => self::$known['TransitGateway'] ??= new self('TransitGateway'),
            'TransitGatewayAttachment' => self::$known['TransitGatewayAttachment'] ??= new self('TransitGatewayAttachment'),
            'RegionalNatGateway' => self::$known['RegionalNatGateway'] ??= new self('RegionalNatGateway'),
            'CoreNetwork' => self::$known['CoreNetwork'] ??= new self('CoreNetwork'),
            'CoreNetworkEdge' => self::$known['CoreNetworkEdge'] ??= new self('CoreNetworkEdge'),
            'CoreNetworkAttachment' => self::$known['CoreNetworkAttachment'] ??= new self('CoreNetworkAttachment'),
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
        return [self::vpc(), self::subnet(), self::networkInterface(), self::transitGateway(), self::transitGatewayAttachment(), self::regionalNatGateway(), self::coreNetwork(), self::coreNetworkEdge(), self::coreNetworkAttachment()];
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
        return Schemas::flowLogsResourceType();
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
