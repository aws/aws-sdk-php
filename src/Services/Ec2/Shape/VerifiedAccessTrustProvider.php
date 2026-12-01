<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes a Verified Access trust provider.
 */
final class VerifiedAccessTrustProvider implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessTrustProvider';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TRUST_PROVIDER_TYPE;
    private static Schema $SCHEMA_USER_TRUST_PROVIDER_TYPE;
    private static Schema $SCHEMA_DEVICE_TRUST_PROVIDER_TYPE;
    private static Schema $SCHEMA_OIDC_OPTIONS;
    private static Schema $SCHEMA_DEVICE_OPTIONS;
    private static Schema $SCHEMA_POLICY_REFERENCE_NAME;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_LAST_UPDATED_TIME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SSE_SPECIFICATION;
    private static Schema $SCHEMA_NATIVE_APPLICATION_OIDC_OPTIONS;

    public readonly ?TrustProviderType $trustProviderType;
    public readonly ?UserTrustProviderType $userTrustProviderType;
    public readonly ?DeviceTrustProviderType $deviceTrustProviderType;

    /**
     * @param ?string $verifiedAccessTrustProviderId The ID of the Amazon Web Services Verified Access trust provider.
     * @param ?string $description A description for the Amazon Web Services Verified Access trust provider.
     * @param ?TrustProviderType $trustProviderType The type of Verified Access trust provider.
     * @param ?UserTrustProviderType $userTrustProviderType The type of user-based trust provider.
     * @param ?DeviceTrustProviderType $deviceTrustProviderType The type of device-based trust provider.
     * @param ?OidcOptions $oidcOptions The options for an OpenID Connect-compatible user-identity trust provider.
     * @param ?DeviceOptions $deviceOptions The options for device-identity trust provider.
     * @param ?string $policyReferenceName The identifier to be used when working with policy rules.
     * @param ?string $creationTime The creation time.
     * @param ?string $lastUpdatedTime The last updated time.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?VerifiedAccessSseSpecificationResponse $sseSpecification The options in use for server side encryption.
     * @param ?NativeApplicationOidcOptions $nativeApplicationOidcOptions The OpenID Connect (OIDC) options.
     */
    public function __construct(
        public readonly ?string $verifiedAccessTrustProviderId = null,
        public readonly ?string $description = null,
        TrustProviderType|string|null $trustProviderType = null,
        UserTrustProviderType|string|null $userTrustProviderType = null,
        DeviceTrustProviderType|string|null $deviceTrustProviderType = null,
        public readonly ?OidcOptions $oidcOptions = null,
        public readonly ?DeviceOptions $deviceOptions = null,
        public readonly ?string $policyReferenceName = null,
        public readonly ?string $creationTime = null,
        public readonly ?string $lastUpdatedTime = null,
        public readonly ?array $tags = null,
        public readonly ?VerifiedAccessSseSpecificationResponse $sseSpecification = null,
        public readonly ?NativeApplicationOidcOptions $nativeApplicationOidcOptions = null
    ) {
        $this->trustProviderType = $trustProviderType === null || $trustProviderType instanceof TrustProviderType ? $trustProviderType : TrustProviderType::fromValue($trustProviderType);
        $this->userTrustProviderType = $userTrustProviderType === null || $userTrustProviderType instanceof UserTrustProviderType ? $userTrustProviderType : UserTrustProviderType::fromValue($userTrustProviderType);
        $this->deviceTrustProviderType = $deviceTrustProviderType === null || $deviceTrustProviderType instanceof DeviceTrustProviderType ? $deviceTrustProviderType : DeviceTrustProviderType::fromValue($deviceTrustProviderType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessTrustProvider();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER_ID = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_TRUST_PROVIDER_TYPE = $m[2];
        self::$SCHEMA_USER_TRUST_PROVIDER_TYPE = $m[3];
        self::$SCHEMA_DEVICE_TRUST_PROVIDER_TYPE = $m[4];
        self::$SCHEMA_OIDC_OPTIONS = $m[5];
        self::$SCHEMA_DEVICE_OPTIONS = $m[6];
        self::$SCHEMA_POLICY_REFERENCE_NAME = $m[7];
        self::$SCHEMA_CREATION_TIME = $m[8];
        self::$SCHEMA_LAST_UPDATED_TIME = $m[9];
        self::$SCHEMA_TAGS = $m[10];
        self::$SCHEMA_SSE_SPECIFICATION = $m[11];
        self::$SCHEMA_NATIVE_APPLICATION_OIDC_OPTIONS = $m[12];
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
        if (isset($this->verifiedAccessTrustProviderId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER_ID, $this->verifiedAccessTrustProviderId, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->trustProviderType)) {
            $serializer->serializeString(self::$SCHEMA_TRUST_PROVIDER_TYPE, $this->trustProviderType->value, 2);
        }
        if (isset($this->userTrustProviderType)) {
            $serializer->serializeString(self::$SCHEMA_USER_TRUST_PROVIDER_TYPE, $this->userTrustProviderType->value, 3);
        }
        if (isset($this->deviceTrustProviderType)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_TRUST_PROVIDER_TYPE, $this->deviceTrustProviderType->value, 4);
        }
        if (isset($this->oidcOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_OIDC_OPTIONS, $this->oidcOptions, 5);
        }
        if (isset($this->deviceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DEVICE_OPTIONS, $this->deviceOptions, 6);
        }
        if (isset($this->policyReferenceName)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_REFERENCE_NAME, $this->policyReferenceName, 7);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeString(self::$SCHEMA_CREATION_TIME, $this->creationTime, 8);
        }
        if (isset($this->lastUpdatedTime)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATED_TIME, $this->lastUpdatedTime, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
        if (isset($this->sseSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_SSE_SPECIFICATION, $this->sseSpecification, 11);
        }
        if (isset($this->nativeApplicationOidcOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_NATIVE_APPLICATION_OIDC_OPTIONS, $this->nativeApplicationOidcOptions, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessTrustProviderId,
            1 => $this->description,
            2 => $this->trustProviderType,
            3 => $this->userTrustProviderType,
            4 => $this->deviceTrustProviderType,
            5 => $this->oidcOptions,
            6 => $this->deviceOptions,
            7 => $this->policyReferenceName,
            8 => $this->creationTime,
            9 => $this->lastUpdatedTime,
            10 => $this->tags,
            11 => $this->sseSpecification,
            12 => $this->nativeApplicationOidcOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessTrustProviderId,
            $this->description,
            $this->trustProviderType,
            $this->userTrustProviderType,
            $this->deviceTrustProviderType,
            $this->oidcOptions,
            $this->deviceOptions,
            $this->policyReferenceName,
            $this->creationTime,
            $this->lastUpdatedTime,
            $this->tags,
            $this->sseSpecification,
            $this->nativeApplicationOidcOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
