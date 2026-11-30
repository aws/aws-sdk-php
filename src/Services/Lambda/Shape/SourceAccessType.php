<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class SourceAccessType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#SourceAccessType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function basicAuth(): self
    {
        return self::$known['BASIC_AUTH'] ??= new self('BASIC_AUTH');
    }

    public static function vpcSubnet(): self
    {
        return self::$known['VPC_SUBNET'] ??= new self('VPC_SUBNET');
    }

    public static function vpcSecurityGroup(): self
    {
        return self::$known['VPC_SECURITY_GROUP'] ??= new self('VPC_SECURITY_GROUP');
    }

    public static function saslScram512Auth(): self
    {
        return self::$known['SASL_SCRAM_512_AUTH'] ??= new self('SASL_SCRAM_512_AUTH');
    }

    public static function saslScram256Auth(): self
    {
        return self::$known['SASL_SCRAM_256_AUTH'] ??= new self('SASL_SCRAM_256_AUTH');
    }

    public static function virtualHost(): self
    {
        return self::$known['VIRTUAL_HOST'] ??= new self('VIRTUAL_HOST');
    }

    public static function clientCertificateTlsAuth(): self
    {
        return self::$known['CLIENT_CERTIFICATE_TLS_AUTH'] ??= new self('CLIENT_CERTIFICATE_TLS_AUTH');
    }

    public static function serverRootCaCertificate(): self
    {
        return self::$known['SERVER_ROOT_CA_CERTIFICATE'] ??= new self('SERVER_ROOT_CA_CERTIFICATE');
    }

    public static function oauthbearerAuth(): self
    {
        return self::$known['OAUTHBEARER_AUTH'] ??= new self('OAUTHBEARER_AUTH');
    }

    public static function oauthbearerScope(): self
    {
        return self::$known['OAUTHBEARER_SCOPE'] ??= new self('OAUTHBEARER_SCOPE');
    }

    public static function oauthbearerAudience(): self
    {
        return self::$known['OAUTHBEARER_AUDIENCE'] ??= new self('OAUTHBEARER_AUDIENCE');
    }

    public static function oauthbearerLogicalCluster(): self
    {
        return self::$known['OAUTHBEARER_LOGICAL_CLUSTER'] ??= new self('OAUTHBEARER_LOGICAL_CLUSTER');
    }

    public static function oauthbearerIdentityPool(): self
    {
        return self::$known['OAUTHBEARER_IDENTITY_POOL'] ??= new self('OAUTHBEARER_IDENTITY_POOL');
    }

    public static function iamAuth(): self
    {
        return self::$known['IAM_AUTH'] ??= new self('IAM_AUTH');
    }

    public static function iamOauthbearerAuth(): self
    {
        return self::$known['IAM_OAUTHBEARER_AUTH'] ??= new self('IAM_OAUTHBEARER_AUTH');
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
            'BASIC_AUTH' => self::$known['BASIC_AUTH'] ??= new self('BASIC_AUTH'),
            'VPC_SUBNET' => self::$known['VPC_SUBNET'] ??= new self('VPC_SUBNET'),
            'VPC_SECURITY_GROUP' => self::$known['VPC_SECURITY_GROUP'] ??= new self('VPC_SECURITY_GROUP'),
            'SASL_SCRAM_512_AUTH' => self::$known['SASL_SCRAM_512_AUTH'] ??= new self('SASL_SCRAM_512_AUTH'),
            'SASL_SCRAM_256_AUTH' => self::$known['SASL_SCRAM_256_AUTH'] ??= new self('SASL_SCRAM_256_AUTH'),
            'VIRTUAL_HOST' => self::$known['VIRTUAL_HOST'] ??= new self('VIRTUAL_HOST'),
            'CLIENT_CERTIFICATE_TLS_AUTH' => self::$known['CLIENT_CERTIFICATE_TLS_AUTH'] ??= new self('CLIENT_CERTIFICATE_TLS_AUTH'),
            'SERVER_ROOT_CA_CERTIFICATE' => self::$known['SERVER_ROOT_CA_CERTIFICATE'] ??= new self('SERVER_ROOT_CA_CERTIFICATE'),
            'OAUTHBEARER_AUTH' => self::$known['OAUTHBEARER_AUTH'] ??= new self('OAUTHBEARER_AUTH'),
            'OAUTHBEARER_SCOPE' => self::$known['OAUTHBEARER_SCOPE'] ??= new self('OAUTHBEARER_SCOPE'),
            'OAUTHBEARER_AUDIENCE' => self::$known['OAUTHBEARER_AUDIENCE'] ??= new self('OAUTHBEARER_AUDIENCE'),
            'OAUTHBEARER_LOGICAL_CLUSTER' => self::$known['OAUTHBEARER_LOGICAL_CLUSTER'] ??= new self('OAUTHBEARER_LOGICAL_CLUSTER'),
            'OAUTHBEARER_IDENTITY_POOL' => self::$known['OAUTHBEARER_IDENTITY_POOL'] ??= new self('OAUTHBEARER_IDENTITY_POOL'),
            'IAM_AUTH' => self::$known['IAM_AUTH'] ??= new self('IAM_AUTH'),
            'IAM_OAUTHBEARER_AUTH' => self::$known['IAM_OAUTHBEARER_AUTH'] ??= new self('IAM_OAUTHBEARER_AUTH'),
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
        return [self::basicAuth(), self::vpcSubnet(), self::vpcSecurityGroup(), self::saslScram512Auth(), self::saslScram256Auth(), self::virtualHost(), self::clientCertificateTlsAuth(), self::serverRootCaCertificate(), self::oauthbearerAuth(), self::oauthbearerScope(), self::oauthbearerAudience(), self::oauthbearerLogicalCluster(), self::oauthbearerIdentityPool(), self::iamAuth(), self::iamOauthbearerAuth()];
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
        return Schemas::sourceAccessType();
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
