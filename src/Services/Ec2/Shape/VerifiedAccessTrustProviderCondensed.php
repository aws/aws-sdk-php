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
 * Condensed information about a trust provider.
 */
final class VerifiedAccessTrustProviderCondensed implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessTrustProviderCondensed';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TRUST_PROVIDER_TYPE;
    private static Schema $SCHEMA_USER_TRUST_PROVIDER_TYPE;
    private static Schema $SCHEMA_DEVICE_TRUST_PROVIDER_TYPE;

    public readonly ?TrustProviderType $trustProviderType;
    public readonly ?UserTrustProviderType $userTrustProviderType;
    public readonly ?DeviceTrustProviderType $deviceTrustProviderType;

    /**
     * @param ?string $verifiedAccessTrustProviderId The ID of the trust provider.
     * @param ?string $description The description of trust provider.
     * @param ?TrustProviderType $trustProviderType The type of trust provider (user- or device-based).
     * @param ?UserTrustProviderType $userTrustProviderType The type of user-based trust provider.
     * @param ?DeviceTrustProviderType $deviceTrustProviderType The type of device-based trust provider.
     */
    public function __construct(
        public readonly ?string $verifiedAccessTrustProviderId = null,
        public readonly ?string $description = null,
        TrustProviderType|string|null $trustProviderType = null,
        UserTrustProviderType|string|null $userTrustProviderType = null,
        DeviceTrustProviderType|string|null $deviceTrustProviderType = null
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
        $s = Schemas::verifiedAccessTrustProviderCondensed();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDER_ID = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_TRUST_PROVIDER_TYPE = $m[2];
        self::$SCHEMA_USER_TRUST_PROVIDER_TYPE = $m[3];
        self::$SCHEMA_DEVICE_TRUST_PROVIDER_TYPE = $m[4];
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
            $this->deviceTrustProviderType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
