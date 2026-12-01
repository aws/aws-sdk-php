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
 * Describes the options when creating an Amazon Web Services Verified Access trust provider using the device type.
 */
final class CreateVerifiedAccessTrustProviderDeviceOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVerifiedAccessTrustProviderDeviceOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TENANT_ID;
    private static Schema $SCHEMA_PUBLIC_SIGNING_KEY_URL;

    /**
     * @param ?string $tenantId The ID of the tenant application with the device-identity provider.
     * @param ?string $publicSigningKeyUrl The URL Amazon Web Services Verified Access will use to verify the authenticity
     *        of the device tokens.
     */
    public function __construct(
        public readonly ?string $tenantId = null,
        public readonly ?string $publicSigningKeyUrl = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVerifiedAccessTrustProviderDeviceOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TENANT_ID = $m[0];
        self::$SCHEMA_PUBLIC_SIGNING_KEY_URL = $m[1];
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
        if (isset($this->tenantId)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_ID, $this->tenantId, 0);
        }
        if (isset($this->publicSigningKeyUrl)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_SIGNING_KEY_URL, $this->publicSigningKeyUrl, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tenantId,
            1 => $this->publicSigningKeyUrl,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->tenantId,
            $this->publicSigningKeyUrl
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
