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

final class ReportInstanceReasonCodes implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ReportInstanceReasonCodes';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function instance_stuck_in_state(): self
    {
        return self::$known['instance-stuck-in-state'] ??= new self('instance-stuck-in-state');
    }

    public static function unresponsive(): self
    {
        return self::$known['unresponsive'] ??= new self('unresponsive');
    }

    public static function not_accepting_credentials(): self
    {
        return self::$known['not-accepting-credentials'] ??= new self('not-accepting-credentials');
    }

    public static function password_not_available(): self
    {
        return self::$known['password-not-available'] ??= new self('password-not-available');
    }

    public static function performance_network(): self
    {
        return self::$known['performance-network'] ??= new self('performance-network');
    }

    public static function performance_instance_store(): self
    {
        return self::$known['performance-instance-store'] ??= new self('performance-instance-store');
    }

    public static function performance_ebs_volume(): self
    {
        return self::$known['performance-ebs-volume'] ??= new self('performance-ebs-volume');
    }

    public static function performance_other(): self
    {
        return self::$known['performance-other'] ??= new self('performance-other');
    }

    public static function other(): self
    {
        return self::$known['other'] ??= new self('other');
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
            'instance-stuck-in-state' => self::$known['instance-stuck-in-state'] ??= new self('instance-stuck-in-state'),
            'unresponsive' => self::$known['unresponsive'] ??= new self('unresponsive'),
            'not-accepting-credentials' => self::$known['not-accepting-credentials'] ??= new self('not-accepting-credentials'),
            'password-not-available' => self::$known['password-not-available'] ??= new self('password-not-available'),
            'performance-network' => self::$known['performance-network'] ??= new self('performance-network'),
            'performance-instance-store' => self::$known['performance-instance-store'] ??= new self('performance-instance-store'),
            'performance-ebs-volume' => self::$known['performance-ebs-volume'] ??= new self('performance-ebs-volume'),
            'performance-other' => self::$known['performance-other'] ??= new self('performance-other'),
            'other' => self::$known['other'] ??= new self('other'),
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
        return [self::instance_stuck_in_state(), self::unresponsive(), self::not_accepting_credentials(), self::password_not_available(), self::performance_network(), self::performance_instance_store(), self::performance_ebs_volume(), self::performance_other(), self::other()];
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
        return Schemas::reportInstanceReasonCodes();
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
