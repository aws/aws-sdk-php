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

final class InstanceAttributeName implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceAttributeName';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function instanceType(): self
    {
        return self::$known['instanceType'] ??= new self('instanceType');
    }

    public static function kernel(): self
    {
        return self::$known['kernel'] ??= new self('kernel');
    }

    public static function ramdisk(): self
    {
        return self::$known['ramdisk'] ??= new self('ramdisk');
    }

    public static function userData(): self
    {
        return self::$known['userData'] ??= new self('userData');
    }

    public static function disableApiTermination(): self
    {
        return self::$known['disableApiTermination'] ??= new self('disableApiTermination');
    }

    public static function instanceInitiatedShutdownBehavior(): self
    {
        return self::$known['instanceInitiatedShutdownBehavior'] ??= new self('instanceInitiatedShutdownBehavior');
    }

    public static function rootDeviceName(): self
    {
        return self::$known['rootDeviceName'] ??= new self('rootDeviceName');
    }

    public static function blockDeviceMapping(): self
    {
        return self::$known['blockDeviceMapping'] ??= new self('blockDeviceMapping');
    }

    public static function productCodes(): self
    {
        return self::$known['productCodes'] ??= new self('productCodes');
    }

    public static function sourceDestCheck(): self
    {
        return self::$known['sourceDestCheck'] ??= new self('sourceDestCheck');
    }

    public static function groupSet(): self
    {
        return self::$known['groupSet'] ??= new self('groupSet');
    }

    public static function ebsOptimized(): self
    {
        return self::$known['ebsOptimized'] ??= new self('ebsOptimized');
    }

    public static function sriovNetSupport(): self
    {
        return self::$known['sriovNetSupport'] ??= new self('sriovNetSupport');
    }

    public static function enaSupport(): self
    {
        return self::$known['enaSupport'] ??= new self('enaSupport');
    }

    public static function enclaveOptions(): self
    {
        return self::$known['enclaveOptions'] ??= new self('enclaveOptions');
    }

    public static function disableApiStop(): self
    {
        return self::$known['disableApiStop'] ??= new self('disableApiStop');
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
            'instanceType' => self::$known['instanceType'] ??= new self('instanceType'),
            'kernel' => self::$known['kernel'] ??= new self('kernel'),
            'ramdisk' => self::$known['ramdisk'] ??= new self('ramdisk'),
            'userData' => self::$known['userData'] ??= new self('userData'),
            'disableApiTermination' => self::$known['disableApiTermination'] ??= new self('disableApiTermination'),
            'instanceInitiatedShutdownBehavior' => self::$known['instanceInitiatedShutdownBehavior'] ??= new self('instanceInitiatedShutdownBehavior'),
            'rootDeviceName' => self::$known['rootDeviceName'] ??= new self('rootDeviceName'),
            'blockDeviceMapping' => self::$known['blockDeviceMapping'] ??= new self('blockDeviceMapping'),
            'productCodes' => self::$known['productCodes'] ??= new self('productCodes'),
            'sourceDestCheck' => self::$known['sourceDestCheck'] ??= new self('sourceDestCheck'),
            'groupSet' => self::$known['groupSet'] ??= new self('groupSet'),
            'ebsOptimized' => self::$known['ebsOptimized'] ??= new self('ebsOptimized'),
            'sriovNetSupport' => self::$known['sriovNetSupport'] ??= new self('sriovNetSupport'),
            'enaSupport' => self::$known['enaSupport'] ??= new self('enaSupport'),
            'enclaveOptions' => self::$known['enclaveOptions'] ??= new self('enclaveOptions'),
            'disableApiStop' => self::$known['disableApiStop'] ??= new self('disableApiStop'),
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
        return [self::instanceType(), self::kernel(), self::ramdisk(), self::userData(), self::disableApiTermination(), self::instanceInitiatedShutdownBehavior(), self::rootDeviceName(), self::blockDeviceMapping(), self::productCodes(), self::sourceDestCheck(), self::groupSet(), self::ebsOptimized(), self::sriovNetSupport(), self::enaSupport(), self::enclaveOptions(), self::disableApiStop()];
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
        return Schemas::instanceAttributeName();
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
