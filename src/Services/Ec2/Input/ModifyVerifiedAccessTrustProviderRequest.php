<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ModifyVerifiedAccessNativeApplicationOidcOptions;
use Aws\Services\Ec2\Shape\ModifyVerifiedAccessTrustProviderDeviceOptions;
use Aws\Services\Ec2\Shape\ModifyVerifiedAccessTrustProviderOidcOptions;
use Aws\Services\Ec2\Shape\VerifiedAccessSseSpecificationRequest;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ModifyVerifiedAccessTrustProviderRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVerifiedAccessTrustProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER_ID;
    private static Schema $SCHEMA_OIDC_OPTIONS;
    private static Schema $SCHEMA_DEVICE_OPTIONS;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_SSE_SPECIFICATION;
    private static Schema $SCHEMA_NATIVE_APPLICATION_OIDC_OPTIONS;

    /**
     * @param ?string $verifiedAccessTrustProviderId The ID of the Verified Access trust provider.
     * @param ?ModifyVerifiedAccessTrustProviderOidcOptions $oidcOptions The options for an OpenID Connect-compatible
     *        user-identity trust provider.
     * @param ?ModifyVerifiedAccessTrustProviderDeviceOptions $deviceOptions The options for a device-based trust provider.
     *        This parameter is required when the provider type is device.
     * @param ?string $description A description for the Verified Access trust provider.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken A unique, case-sensitive token that you provide to ensure idempotency of your
     *        modification request. For more information, see Ensuring idempotency.
     * @param ?VerifiedAccessSseSpecificationRequest $sseSpecification The options for server side encryption.
     * @param ?ModifyVerifiedAccessNativeApplicationOidcOptions $nativeApplicationOidcOptions The OpenID Connect (OIDC)
     *        options.
     */
    public function __construct(
        public readonly ?string $verifiedAccessTrustProviderId = null,
        public readonly ?ModifyVerifiedAccessTrustProviderOidcOptions $oidcOptions = null,
        public readonly ?ModifyVerifiedAccessTrustProviderDeviceOptions $deviceOptions = null,
        public readonly ?string $description = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null,
        public readonly ?VerifiedAccessSseSpecificationRequest $sseSpecification = null,
        public readonly ?ModifyVerifiedAccessNativeApplicationOidcOptions $nativeApplicationOidcOptions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVerifiedAccessTrustProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER_ID = $m[0];
        self::$SCHEMA_OIDC_OPTIONS = $m[1];
        self::$SCHEMA_DEVICE_OPTIONS = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_CLIENT_TOKEN = $m[5];
        self::$SCHEMA_SSE_SPECIFICATION = $m[6];
        self::$SCHEMA_NATIVE_APPLICATION_OIDC_OPTIONS = $m[7];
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
        if (isset($this->oidcOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_OIDC_OPTIONS, $this->oidcOptions, 1);
        }
        if (isset($this->deviceOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DEVICE_OPTIONS, $this->deviceOptions, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 5);
        }
        if (isset($this->sseSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_SSE_SPECIFICATION, $this->sseSpecification, 6);
        }
        if (isset($this->nativeApplicationOidcOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_NATIVE_APPLICATION_OIDC_OPTIONS, $this->nativeApplicationOidcOptions, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessTrustProviderId,
            1 => $this->oidcOptions,
            2 => $this->deviceOptions,
            3 => $this->description,
            4 => $this->dryRun,
            5 => $this->clientToken,
            6 => $this->sseSpecification,
            7 => $this->nativeApplicationOidcOptions,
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
            $this->oidcOptions,
            $this->deviceOptions,
            $this->description,
            $this->dryRun,
            $this->clientToken,
            $this->sseSpecification,
            $this->nativeApplicationOidcOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
