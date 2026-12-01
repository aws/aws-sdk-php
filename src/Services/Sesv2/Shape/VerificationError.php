<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class VerificationError implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#VerificationError';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function serviceError(): self
    {
        return self::$known['SERVICE_ERROR'] ??= new self('SERVICE_ERROR');
    }

    public static function dnsServerError(): self
    {
        return self::$known['DNS_SERVER_ERROR'] ??= new self('DNS_SERVER_ERROR');
    }

    public static function hostNotFound(): self
    {
        return self::$known['HOST_NOT_FOUND'] ??= new self('HOST_NOT_FOUND');
    }

    public static function typeNotFound(): self
    {
        return self::$known['TYPE_NOT_FOUND'] ??= new self('TYPE_NOT_FOUND');
    }

    public static function invalidValue(): self
    {
        return self::$known['INVALID_VALUE'] ??= new self('INVALID_VALUE');
    }

    public static function replicationAccessDenied(): self
    {
        return self::$known['REPLICATION_ACCESS_DENIED'] ??= new self('REPLICATION_ACCESS_DENIED');
    }

    public static function replicationPrimaryNotFound(): self
    {
        return self::$known['REPLICATION_PRIMARY_NOT_FOUND'] ??= new self('REPLICATION_PRIMARY_NOT_FOUND');
    }

    public static function replicationPrimaryByoDkimNotSupported(): self
    {
        return self::$known['REPLICATION_PRIMARY_BYO_DKIM_NOT_SUPPORTED'] ??= new self('REPLICATION_PRIMARY_BYO_DKIM_NOT_SUPPORTED');
    }

    public static function replicationReplicaAsPrimaryNotSupported(): self
    {
        return self::$known['REPLICATION_REPLICA_AS_PRIMARY_NOT_SUPPORTED'] ??= new self('REPLICATION_REPLICA_AS_PRIMARY_NOT_SUPPORTED');
    }

    public static function replicationPrimaryInvalidRegion(): self
    {
        return self::$known['REPLICATION_PRIMARY_INVALID_REGION'] ??= new self('REPLICATION_PRIMARY_INVALID_REGION');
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
            'SERVICE_ERROR' => self::$known['SERVICE_ERROR'] ??= new self('SERVICE_ERROR'),
            'DNS_SERVER_ERROR' => self::$known['DNS_SERVER_ERROR'] ??= new self('DNS_SERVER_ERROR'),
            'HOST_NOT_FOUND' => self::$known['HOST_NOT_FOUND'] ??= new self('HOST_NOT_FOUND'),
            'TYPE_NOT_FOUND' => self::$known['TYPE_NOT_FOUND'] ??= new self('TYPE_NOT_FOUND'),
            'INVALID_VALUE' => self::$known['INVALID_VALUE'] ??= new self('INVALID_VALUE'),
            'REPLICATION_ACCESS_DENIED' => self::$known['REPLICATION_ACCESS_DENIED'] ??= new self('REPLICATION_ACCESS_DENIED'),
            'REPLICATION_PRIMARY_NOT_FOUND' => self::$known['REPLICATION_PRIMARY_NOT_FOUND'] ??= new self('REPLICATION_PRIMARY_NOT_FOUND'),
            'REPLICATION_PRIMARY_BYO_DKIM_NOT_SUPPORTED' => self::$known['REPLICATION_PRIMARY_BYO_DKIM_NOT_SUPPORTED'] ??= new self('REPLICATION_PRIMARY_BYO_DKIM_NOT_SUPPORTED'),
            'REPLICATION_REPLICA_AS_PRIMARY_NOT_SUPPORTED' => self::$known['REPLICATION_REPLICA_AS_PRIMARY_NOT_SUPPORTED'] ??= new self('REPLICATION_REPLICA_AS_PRIMARY_NOT_SUPPORTED'),
            'REPLICATION_PRIMARY_INVALID_REGION' => self::$known['REPLICATION_PRIMARY_INVALID_REGION'] ??= new self('REPLICATION_PRIMARY_INVALID_REGION'),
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
        return [self::serviceError(), self::dnsServerError(), self::hostNotFound(), self::typeNotFound(), self::invalidValue(), self::replicationAccessDenied(), self::replicationPrimaryNotFound(), self::replicationPrimaryByoDkimNotSupported(), self::replicationReplicaAsPrimaryNotSupported(), self::replicationPrimaryInvalidRegion()];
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
        return Schemas::verificationError();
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
