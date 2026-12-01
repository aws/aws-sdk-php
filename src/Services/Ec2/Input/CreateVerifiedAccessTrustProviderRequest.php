<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CreateVerifiedAccessNativeApplicationOidcOptions;
use Aws\Services\Ec2\Shape\CreateVerifiedAccessTrustProviderDeviceOptions;
use Aws\Services\Ec2\Shape\CreateVerifiedAccessTrustProviderOidcOptions;
use Aws\Services\Ec2\Shape\DeviceTrustProviderType;
use Aws\Services\Ec2\Shape\TrustProviderType;
use Aws\Services\Ec2\Shape\UserTrustProviderType;
use Aws\Services\Ec2\Shape\VerifiedAccessSseSpecificationRequest;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class CreateVerifiedAccessTrustProviderRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVerifiedAccessTrustProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRUST_PROVIDER_TYPE;
    private static Schema $SCHEMA_POLICY_REFERENCE_NAME;
    private static Schema $SCHEMA_USER_TRUST_PROVIDER_TYPE;
    private static Schema $SCHEMA_DEVICE_TRUST_PROVIDER_TYPE;
    private static Schema $SCHEMA_OIDC_OPTIONS;
    private static Schema $SCHEMA_DEVICE_OPTIONS;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SSE_SPECIFICATION;
    private static Schema $SCHEMA_NATIVE_APPLICATION_OIDC_OPTIONS;

    public readonly ?TrustProviderType $trustProviderType;
    public readonly ?UserTrustProviderType $userTrustProviderType;
    public readonly ?DeviceTrustProviderType $deviceTrustProviderType;

    /**
     * @param ?TrustProviderType $trustProviderType The type of trust provider.
     * @param ?string $policyReferenceName The identifier to be used when working with policy rules.
     * @param ?UserTrustProviderType $userTrustProviderType The type of user-based trust provider. This parameter is
     *        required when the provider type is user.
     * @param ?DeviceTrustProviderType $deviceTrustProviderType The type of device-based trust provider. This parameter is
     *        required when the provider type is device.
     * @param ?CreateVerifiedAccessTrustProviderOidcOptions $oidcOptions The options for a OpenID Connect-compatible
     *        user-identity trust provider. This parameter is required when the provider type is user.
     * @param ?CreateVerifiedAccessTrustProviderDeviceOptions $deviceOptions The options for a device-based trust provider.
     *        This parameter is required when the provider type is device.
     * @param ?string $description A description for the Verified Access trust provider.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken A unique, case-sensitive token that you provide to ensure idempotency of your
     *        modification request. For more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?VerifiedAccessSseSpecificationRequest $sseSpecification The options for server side encryption.
     * @param ?CreateVerifiedAccessNativeApplicationOidcOptions $nativeApplicationOidcOptions The OpenID Connect (OIDC)
     *        options.
     */
    public function __construct(
        TrustProviderType|string|null $trustProviderType = null,
        public readonly ?string $policyReferenceName = null,
        UserTrustProviderType|string|null $userTrustProviderType = null,
        DeviceTrustProviderType|string|null $deviceTrustProviderType = null,
        public readonly ?CreateVerifiedAccessTrustProviderOidcOptions $oidcOptions = null,
        public readonly ?CreateVerifiedAccessTrustProviderDeviceOptions $deviceOptions = null,
        public readonly ?string $description = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?VerifiedAccessSseSpecificationRequest $sseSpecification = null,
        public readonly ?CreateVerifiedAccessNativeApplicationOidcOptions $nativeApplicationOidcOptions = null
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
        $s = Schemas::createVerifiedAccessTrustProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRUST_PROVIDER_TYPE = $m[0];
        self::$SCHEMA_POLICY_REFERENCE_NAME = $m[1];
        self::$SCHEMA_USER_TRUST_PROVIDER_TYPE = $m[2];
        self::$SCHEMA_DEVICE_TRUST_PROVIDER_TYPE = $m[3];
        self::$SCHEMA_OIDC_OPTIONS = $m[4];
        self::$SCHEMA_DEVICE_OPTIONS = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[7];
        self::$SCHEMA_CLIENT_TOKEN = $m[8];
        self::$SCHEMA_DRY_RUN = $m[9];
        self::$SCHEMA_SSE_SPECIFICATION = $m[10];
        self::$SCHEMA_NATIVE_APPLICATION_OIDC_OPTIONS = $m[11];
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
        if (isset($this->policyReferenceName)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_REFERENCE_NAME, $this->policyReferenceName, 1);
        }
        if (isset($this->userTrustProviderType)) {
            $serializer->serializeString(self::$SCHEMA_USER_TRUST_PROVIDER_TYPE, $this->userTrustProviderType->value, 2);
        }
        if (isset($this->deviceTrustProviderType)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_TRUST_PROVIDER_TYPE, $this->deviceTrustProviderType->value, 3);
        }
        if (isset($this->oidcOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_OIDC_OPTIONS, $this->oidcOptions, 4);
        }
        if (isset($this->deviceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DEVICE_OPTIONS, $this->deviceOptions, 5);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 7);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 8);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 9);
        }
        if (isset($this->sseSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_SSE_SPECIFICATION, $this->sseSpecification, 10);
        }
        if (isset($this->nativeApplicationOidcOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_NATIVE_APPLICATION_OIDC_OPTIONS, $this->nativeApplicationOidcOptions, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->trustProviderType,
            1 => $this->policyReferenceName,
            2 => $this->userTrustProviderType,
            3 => $this->deviceTrustProviderType,
            4 => $this->oidcOptions,
            5 => $this->deviceOptions,
            6 => $this->description,
            7 => $this->tagSpecifications,
            8 => $this->clientToken,
            9 => $this->dryRun,
            10 => $this->sseSpecification,
            11 => $this->nativeApplicationOidcOptions,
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
            $this->policyReferenceName,
            $this->userTrustProviderType,
            $this->deviceTrustProviderType,
            $this->oidcOptions,
            $this->deviceOptions,
            $this->description,
            $this->tagSpecifications,
            $this->clientToken,
            $this->dryRun,
            $this->sseSpecification,
            $this->nativeApplicationOidcOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
