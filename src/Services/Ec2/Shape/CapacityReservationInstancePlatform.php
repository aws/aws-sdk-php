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

final class CapacityReservationInstancePlatform implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationInstancePlatform';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function linuxUnix(): self
    {
        return self::$known['Linux/UNIX'] ??= new self('Linux/UNIX');
    }

    public static function redHatEnterpriseLinux(): self
    {
        return self::$known['Red Hat Enterprise Linux'] ??= new self('Red Hat Enterprise Linux');
    }

    public static function suseLinux(): self
    {
        return self::$known['SUSE Linux'] ??= new self('SUSE Linux');
    }

    public static function windows(): self
    {
        return self::$known['Windows'] ??= new self('Windows');
    }

    public static function windowsWithSqlServer(): self
    {
        return self::$known['Windows with SQL Server'] ??= new self('Windows with SQL Server');
    }

    public static function windowsWithSqlServerEnterprise(): self
    {
        return self::$known['Windows with SQL Server Enterprise'] ??= new self('Windows with SQL Server Enterprise');
    }

    public static function windowsWithSqlServerStandard(): self
    {
        return self::$known['Windows with SQL Server Standard'] ??= new self('Windows with SQL Server Standard');
    }

    public static function windowsWithSqlServerWeb(): self
    {
        return self::$known['Windows with SQL Server Web'] ??= new self('Windows with SQL Server Web');
    }

    public static function linuxWithSqlServerStandard(): self
    {
        return self::$known['Linux with SQL Server Standard'] ??= new self('Linux with SQL Server Standard');
    }

    public static function linuxWithSqlServerWeb(): self
    {
        return self::$known['Linux with SQL Server Web'] ??= new self('Linux with SQL Server Web');
    }

    public static function linuxWithSqlServerEnterprise(): self
    {
        return self::$known['Linux with SQL Server Enterprise'] ??= new self('Linux with SQL Server Enterprise');
    }

    public static function rhelWithSqlServerStandard(): self
    {
        return self::$known['RHEL with SQL Server Standard'] ??= new self('RHEL with SQL Server Standard');
    }

    public static function rhelWithSqlServerEnterprise(): self
    {
        return self::$known['RHEL with SQL Server Enterprise'] ??= new self('RHEL with SQL Server Enterprise');
    }

    public static function rhelWithSqlServerWeb(): self
    {
        return self::$known['RHEL with SQL Server Web'] ??= new self('RHEL with SQL Server Web');
    }

    public static function rhelWithHa(): self
    {
        return self::$known['RHEL with HA'] ??= new self('RHEL with HA');
    }

    public static function rhelWithHaAndSqlServerStandard(): self
    {
        return self::$known['RHEL with HA and SQL Server Standard'] ??= new self('RHEL with HA and SQL Server Standard');
    }

    public static function rhelWithHaAndSqlServerEnterprise(): self
    {
        return self::$known['RHEL with HA and SQL Server Enterprise'] ??= new self('RHEL with HA and SQL Server Enterprise');
    }

    public static function ubuntuProLinux(): self
    {
        return self::$known['Ubuntu Pro'] ??= new self('Ubuntu Pro');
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
            'Linux/UNIX' => self::$known['Linux/UNIX'] ??= new self('Linux/UNIX'),
            'Red Hat Enterprise Linux' => self::$known['Red Hat Enterprise Linux'] ??= new self('Red Hat Enterprise Linux'),
            'SUSE Linux' => self::$known['SUSE Linux'] ??= new self('SUSE Linux'),
            'Windows' => self::$known['Windows'] ??= new self('Windows'),
            'Windows with SQL Server' => self::$known['Windows with SQL Server'] ??= new self('Windows with SQL Server'),
            'Windows with SQL Server Enterprise' => self::$known['Windows with SQL Server Enterprise'] ??= new self('Windows with SQL Server Enterprise'),
            'Windows with SQL Server Standard' => self::$known['Windows with SQL Server Standard'] ??= new self('Windows with SQL Server Standard'),
            'Windows with SQL Server Web' => self::$known['Windows with SQL Server Web'] ??= new self('Windows with SQL Server Web'),
            'Linux with SQL Server Standard' => self::$known['Linux with SQL Server Standard'] ??= new self('Linux with SQL Server Standard'),
            'Linux with SQL Server Web' => self::$known['Linux with SQL Server Web'] ??= new self('Linux with SQL Server Web'),
            'Linux with SQL Server Enterprise' => self::$known['Linux with SQL Server Enterprise'] ??= new self('Linux with SQL Server Enterprise'),
            'RHEL with SQL Server Standard' => self::$known['RHEL with SQL Server Standard'] ??= new self('RHEL with SQL Server Standard'),
            'RHEL with SQL Server Enterprise' => self::$known['RHEL with SQL Server Enterprise'] ??= new self('RHEL with SQL Server Enterprise'),
            'RHEL with SQL Server Web' => self::$known['RHEL with SQL Server Web'] ??= new self('RHEL with SQL Server Web'),
            'RHEL with HA' => self::$known['RHEL with HA'] ??= new self('RHEL with HA'),
            'RHEL with HA and SQL Server Standard' => self::$known['RHEL with HA and SQL Server Standard'] ??= new self('RHEL with HA and SQL Server Standard'),
            'RHEL with HA and SQL Server Enterprise' => self::$known['RHEL with HA and SQL Server Enterprise'] ??= new self('RHEL with HA and SQL Server Enterprise'),
            'Ubuntu Pro' => self::$known['Ubuntu Pro'] ??= new self('Ubuntu Pro'),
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
        return [self::linuxUnix(), self::redHatEnterpriseLinux(), self::suseLinux(), self::windows(), self::windowsWithSqlServer(), self::windowsWithSqlServerEnterprise(), self::windowsWithSqlServerStandard(), self::windowsWithSqlServerWeb(), self::linuxWithSqlServerStandard(), self::linuxWithSqlServerWeb(), self::linuxWithSqlServerEnterprise(), self::rhelWithSqlServerStandard(), self::rhelWithSqlServerEnterprise(), self::rhelWithSqlServerWeb(), self::rhelWithHa(), self::rhelWithHaAndSqlServerStandard(), self::rhelWithHaAndSqlServerEnterprise(), self::ubuntuProLinux()];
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
        return Schemas::capacityReservationInstancePlatform();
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
