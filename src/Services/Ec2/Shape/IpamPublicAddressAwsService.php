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

final class IpamPublicAddressAwsService implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPublicAddressAwsService';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function natGateway(): self
    {
        return self::$known['nat-gateway'] ??= new self('nat-gateway');
    }

    public static function dms(): self
    {
        return self::$known['database-migration-service'] ??= new self('database-migration-service');
    }

    public static function redshift(): self
    {
        return self::$known['redshift'] ??= new self('redshift');
    }

    public static function ecs(): self
    {
        return self::$known['elastic-container-service'] ??= new self('elastic-container-service');
    }

    public static function rds(): self
    {
        return self::$known['relational-database-service'] ??= new self('relational-database-service');
    }

    public static function s2sVpn(): self
    {
        return self::$known['site-to-site-vpn'] ??= new self('site-to-site-vpn');
    }

    public static function ec2Lb(): self
    {
        return self::$known['load-balancer'] ??= new self('load-balancer');
    }

    public static function aga(): self
    {
        return self::$known['global-accelerator'] ??= new self('global-accelerator');
    }

    public static function cloudfront(): self
    {
        return self::$known['cloudfront'] ??= new self('cloudfront');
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
            'nat-gateway' => self::$known['nat-gateway'] ??= new self('nat-gateway'),
            'database-migration-service' => self::$known['database-migration-service'] ??= new self('database-migration-service'),
            'redshift' => self::$known['redshift'] ??= new self('redshift'),
            'elastic-container-service' => self::$known['elastic-container-service'] ??= new self('elastic-container-service'),
            'relational-database-service' => self::$known['relational-database-service'] ??= new self('relational-database-service'),
            'site-to-site-vpn' => self::$known['site-to-site-vpn'] ??= new self('site-to-site-vpn'),
            'load-balancer' => self::$known['load-balancer'] ??= new self('load-balancer'),
            'global-accelerator' => self::$known['global-accelerator'] ??= new self('global-accelerator'),
            'cloudfront' => self::$known['cloudfront'] ??= new self('cloudfront'),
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
        return [self::natGateway(), self::dms(), self::redshift(), self::ecs(), self::rds(), self::s2sVpn(), self::ec2Lb(), self::aga(), self::cloudfront(), self::other()];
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
        return Schemas::ipamPublicAddressAwsService();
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
