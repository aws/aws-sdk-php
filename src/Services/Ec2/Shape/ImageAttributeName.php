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

final class ImageAttributeName implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ImageAttributeName';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function description(): self
    {
        return self::$known['description'] ??= new self('description');
    }

    public static function kernel(): self
    {
        return self::$known['kernel'] ??= new self('kernel');
    }

    public static function ramdisk(): self
    {
        return self::$known['ramdisk'] ??= new self('ramdisk');
    }

    public static function launchPermission(): self
    {
        return self::$known['launchPermission'] ??= new self('launchPermission');
    }

    public static function productCodes(): self
    {
        return self::$known['productCodes'] ??= new self('productCodes');
    }

    public static function blockDeviceMapping(): self
    {
        return self::$known['blockDeviceMapping'] ??= new self('blockDeviceMapping');
    }

    public static function sriovNetSupport(): self
    {
        return self::$known['sriovNetSupport'] ??= new self('sriovNetSupport');
    }

    public static function bootMode(): self
    {
        return self::$known['bootMode'] ??= new self('bootMode');
    }

    public static function tpmSupport(): self
    {
        return self::$known['tpmSupport'] ??= new self('tpmSupport');
    }

    public static function uefiData(): self
    {
        return self::$known['uefiData'] ??= new self('uefiData');
    }

    public static function lastLaunchedTime(): self
    {
        return self::$known['lastLaunchedTime'] ??= new self('lastLaunchedTime');
    }

    public static function imdsSupport(): self
    {
        return self::$known['imdsSupport'] ??= new self('imdsSupport');
    }

    public static function deregistrationProtection(): self
    {
        return self::$known['deregistrationProtection'] ??= new self('deregistrationProtection');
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
            'description' => self::$known['description'] ??= new self('description'),
            'kernel' => self::$known['kernel'] ??= new self('kernel'),
            'ramdisk' => self::$known['ramdisk'] ??= new self('ramdisk'),
            'launchPermission' => self::$known['launchPermission'] ??= new self('launchPermission'),
            'productCodes' => self::$known['productCodes'] ??= new self('productCodes'),
            'blockDeviceMapping' => self::$known['blockDeviceMapping'] ??= new self('blockDeviceMapping'),
            'sriovNetSupport' => self::$known['sriovNetSupport'] ??= new self('sriovNetSupport'),
            'bootMode' => self::$known['bootMode'] ??= new self('bootMode'),
            'tpmSupport' => self::$known['tpmSupport'] ??= new self('tpmSupport'),
            'uefiData' => self::$known['uefiData'] ??= new self('uefiData'),
            'lastLaunchedTime' => self::$known['lastLaunchedTime'] ??= new self('lastLaunchedTime'),
            'imdsSupport' => self::$known['imdsSupport'] ??= new self('imdsSupport'),
            'deregistrationProtection' => self::$known['deregistrationProtection'] ??= new self('deregistrationProtection'),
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
        return [self::description(), self::kernel(), self::ramdisk(), self::launchPermission(), self::productCodes(), self::blockDeviceMapping(), self::sriovNetSupport(), self::bootMode(), self::tpmSupport(), self::uefiData(), self::lastLaunchedTime(), self::imdsSupport(), self::deregistrationProtection()];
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
        return Schemas::imageAttributeName();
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
