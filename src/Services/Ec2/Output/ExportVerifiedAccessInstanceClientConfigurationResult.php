<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VerifiedAccessInstanceUserTrustProviderClientConfiguration;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ExportVerifiedAccessInstanceClientConfigurationResult implements
    SerializableStructInterface,
    \ArrayAccess,
    JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ExportVerifiedAccessInstanceClientConfigurationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERSION;
    private static Schema $SCHEMA_VERIFIED_ACCESS_INSTANCE_ID;
    private static Schema $SCHEMA_REGION;
    private static Schema $SCHEMA_DEVICE_TRUST_PROVIDERS;
    private static Schema $SCHEMA_USER_TRUST_PROVIDER;
    private static Schema $SCHEMA_OPEN_VPN_CONFIGURATIONS;

    /**
     * @param ?string $version The version.
     * @param ?string $verifiedAccessInstanceId The ID of the Verified Access instance.
     * @param ?string $region The Region.
     * @param list<\Aws\Services\Ec2\Shape\DeviceTrustProviderType>|null $deviceTrustProviders
     * @param ?VerifiedAccessInstanceUserTrustProviderClientConfiguration $userTrustProvider The user identity trust
     *        provider.
     * @param list<\Aws\Services\Ec2\Shape\VerifiedAccessInstanceOpenVpnClientConfiguration>|null $openVpnConfigurations
     */
    public function __construct(
        public readonly ?string $version = null,
        public readonly ?string $verifiedAccessInstanceId = null,
        public readonly ?string $region = null,
        public readonly ?array $deviceTrustProviders = null,
        public readonly ?VerifiedAccessInstanceUserTrustProviderClientConfiguration $userTrustProvider = null,
        public readonly ?array $openVpnConfigurations = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportVerifiedAccessInstanceClientConfigurationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERSION = $m[0];
        self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID = $m[1];
        self::$SCHEMA_REGION = $m[2];
        self::$SCHEMA_DEVICE_TRUST_PROVIDERS = $m[3];
        self::$SCHEMA_USER_TRUST_PROVIDER = $m[4];
        self::$SCHEMA_OPEN_VPN_CONFIGURATIONS = $m[5];
        return self::$SCHEMA = $s;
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
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->version)) {
            $serializer->serializeString(self::$SCHEMA_VERSION, $this->version, 0);
        }
        if (isset($this->verifiedAccessInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID, $this->verifiedAccessInstanceId, 1);
        }
        if (isset($this->region)) {
            $serializer->serializeString(self::$SCHEMA_REGION, $this->region, 2);
        }
        if (isset($this->deviceTrustProviders)) {
            $serializer->serializeList(self::$SCHEMA_DEVICE_TRUST_PROVIDERS, $this->deviceTrustProviders, 3);
        }
        if (isset($this->userTrustProvider)) {
            $serializer->serializeStruct(self::$SCHEMA_USER_TRUST_PROVIDER, $this->userTrustProvider, 4);
        }
        if (isset($this->openVpnConfigurations)) {
            $serializer->serializeList(self::$SCHEMA_OPEN_VPN_CONFIGURATIONS, $this->openVpnConfigurations, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->version,
            1 => $this->verifiedAccessInstanceId,
            2 => $this->region,
            3 => $this->deviceTrustProviders,
            4 => $this->userTrustProvider,
            5 => $this->openVpnConfigurations,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->version,
            $this->verifiedAccessInstanceId,
            $this->region,
            $this->deviceTrustProviders,
            $this->userTrustProvider,
            $this->openVpnConfigurations
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
