<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a device trust provider to configure for a Client VPN endpoint.
 */
final class ClientVpnTrustProviderRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClientVpnTrustProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRUST_PROVIDER_TYPE;
    private static Schema $SCHEMA_TENANT_ID;
    private static Schema $SCHEMA_PUBLIC_SIGNING_KEY_URL;

    public readonly ?ClientVpnDeviceTrustProviderType $trustProviderType;

    /**
     * @param ?ClientVpnDeviceTrustProviderType $trustProviderType The type of the device trust provider. Possible values
     *        include: crowdstrike - CrowdStrike device trust provider. jamf - Jamf device trust provider. jumpcloud -
     * JumpCloud
     *        device trust provider.
     * @param ?string $tenantId The tenant ID associated with your device trust provider account.
     * @param ?string $publicSigningKeyUrl The URL of the public signing key that is used to verify the identity token
     *        issued by the device trust provider.
     */
    public function __construct(
        ClientVpnDeviceTrustProviderType|string|null $trustProviderType = null,
        public readonly ?string $tenantId = null,
        public readonly ?string $publicSigningKeyUrl = null
    ) {
        $this->trustProviderType = $trustProviderType === null || $trustProviderType instanceof ClientVpnDeviceTrustProviderType ? $trustProviderType : ClientVpnDeviceTrustProviderType::fromValue($trustProviderType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::clientVpnTrustProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRUST_PROVIDER_TYPE = $m[0];
        self::$SCHEMA_TENANT_ID = $m[1];
        self::$SCHEMA_PUBLIC_SIGNING_KEY_URL = $m[2];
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
        if (isset($this->trustProviderType)) {
            $serializer->serializeString(self::$SCHEMA_TRUST_PROVIDER_TYPE, $this->trustProviderType->value, 0);
        }
        if (isset($this->tenantId)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_ID, $this->tenantId, 1);
        }
        if (isset($this->publicSigningKeyUrl)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_SIGNING_KEY_URL, $this->publicSigningKeyUrl, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->trustProviderType,
            1 => $this->tenantId,
            2 => $this->publicSigningKeyUrl,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->trustProviderType,
            $this->tenantId,
            $this->publicSigningKeyUrl
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
