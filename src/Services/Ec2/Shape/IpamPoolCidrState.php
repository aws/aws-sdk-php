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

final class IpamPoolCidrState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPoolCidrState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending_provision(): self
    {
        return self::$known['pending-provision'] ??= new self('pending-provision');
    }

    public static function provisioned(): self
    {
        return self::$known['provisioned'] ??= new self('provisioned');
    }

    public static function failed_provision(): self
    {
        return self::$known['failed-provision'] ??= new self('failed-provision');
    }

    public static function pending_deprovision(): self
    {
        return self::$known['pending-deprovision'] ??= new self('pending-deprovision');
    }

    public static function deprovisioned(): self
    {
        return self::$known['deprovisioned'] ??= new self('deprovisioned');
    }

    public static function failed_deprovision(): self
    {
        return self::$known['failed-deprovision'] ??= new self('failed-deprovision');
    }

    public static function pending_import(): self
    {
        return self::$known['pending-import'] ??= new self('pending-import');
    }

    public static function failed_import(): self
    {
        return self::$known['failed-import'] ??= new self('failed-import');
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
            'pending-provision' => self::$known['pending-provision'] ??= new self('pending-provision'),
            'provisioned' => self::$known['provisioned'] ??= new self('provisioned'),
            'failed-provision' => self::$known['failed-provision'] ??= new self('failed-provision'),
            'pending-deprovision' => self::$known['pending-deprovision'] ??= new self('pending-deprovision'),
            'deprovisioned' => self::$known['deprovisioned'] ??= new self('deprovisioned'),
            'failed-deprovision' => self::$known['failed-deprovision'] ??= new self('failed-deprovision'),
            'pending-import' => self::$known['pending-import'] ??= new self('pending-import'),
            'failed-import' => self::$known['failed-import'] ??= new self('failed-import'),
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
        return [self::pending_provision(), self::provisioned(), self::failed_provision(), self::pending_deprovision(), self::deprovisioned(), self::failed_deprovision(), self::pending_import(), self::failed_import()];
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
        return Schemas::ipamPoolCidrState();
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
