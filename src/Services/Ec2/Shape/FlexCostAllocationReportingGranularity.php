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

/**
 * <p>The resource granularity level at which networking costs are allocated. Valid values are <code>eni</code>,
       
 * <code>ec2</code>, <code>subnet</code>, <code>vpc</code>, <code>account</code>,
            <code>peering-id</code>,
 * and <code>cidr</code>.</p>
         <p>Which values you can use depends on the policy document.
 * <code>peering-id</code> is valid only in a
            <code>PcxFcaPolicyDocument</code>.</p>
 */
final class FlexCostAllocationReportingGranularity implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationReportingGranularity';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function eni(): self
    {
        return self::$known['eni'] ??= new self('eni');
    }

    public static function ec2(): self
    {
        return self::$known['ec2'] ??= new self('ec2');
    }

    public static function subnet(): self
    {
        return self::$known['subnet'] ??= new self('subnet');
    }

    public static function vpc(): self
    {
        return self::$known['vpc'] ??= new self('vpc');
    }

    public static function account(): self
    {
        return self::$known['account'] ??= new self('account');
    }

    public static function peeringId(): self
    {
        return self::$known['peering-id'] ??= new self('peering-id');
    }

    public static function cidr(): self
    {
        return self::$known['cidr'] ??= new self('cidr');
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
            'eni' => self::$known['eni'] ??= new self('eni'),
            'ec2' => self::$known['ec2'] ??= new self('ec2'),
            'subnet' => self::$known['subnet'] ??= new self('subnet'),
            'vpc' => self::$known['vpc'] ??= new self('vpc'),
            'account' => self::$known['account'] ??= new self('account'),
            'peering-id' => self::$known['peering-id'] ??= new self('peering-id'),
            'cidr' => self::$known['cidr'] ??= new self('cidr'),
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
        return [self::eni(), self::ec2(), self::subnet(), self::vpc(), self::account(), self::peeringId(), self::cidr()];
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
        return Schemas::flexCostAllocationReportingGranularity();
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
