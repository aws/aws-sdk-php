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

final class VpcPeeringConnectionStateReasonCode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#VpcPeeringConnectionStateReasonCode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function initiating_request(): self
    {
        return self::$known['initiating-request'] ??= new self('initiating-request');
    }

    public static function pending_acceptance(): self
    {
        return self::$known['pending-acceptance'] ??= new self('pending-acceptance');
    }

    public static function active(): self
    {
        return self::$known['active'] ??= new self('active');
    }

    public static function deleted(): self
    {
        return self::$known['deleted'] ??= new self('deleted');
    }

    public static function rejected(): self
    {
        return self::$known['rejected'] ??= new self('rejected');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function expired(): self
    {
        return self::$known['expired'] ??= new self('expired');
    }

    public static function provisioning(): self
    {
        return self::$known['provisioning'] ??= new self('provisioning');
    }

    public static function deleting(): self
    {
        return self::$known['deleting'] ??= new self('deleting');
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
            'initiating-request' => self::$known['initiating-request'] ??= new self('initiating-request'),
            'pending-acceptance' => self::$known['pending-acceptance'] ??= new self('pending-acceptance'),
            'active' => self::$known['active'] ??= new self('active'),
            'deleted' => self::$known['deleted'] ??= new self('deleted'),
            'rejected' => self::$known['rejected'] ??= new self('rejected'),
            'failed' => self::$known['failed'] ??= new self('failed'),
            'expired' => self::$known['expired'] ??= new self('expired'),
            'provisioning' => self::$known['provisioning'] ??= new self('provisioning'),
            'deleting' => self::$known['deleting'] ??= new self('deleting'),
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
        return [self::initiating_request(), self::pending_acceptance(), self::active(), self::deleted(), self::rejected(), self::failed(), self::expired(), self::provisioning(), self::deleting()];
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
        return Schemas::vpcPeeringConnectionStateReasonCode();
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
