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
 * Describes a Verified Access instance.
 */
final class VerifiedAccessInstance implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessInstance';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_INSTANCE_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDERS;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_LAST_UPDATED_TIME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_FIPS_ENABLED;
    private static Schema $SCHEMA_CIDR_ENDPOINTS_CUSTOM_SUB_DOMAIN;

    /**
     * @param ?string $verifiedAccessInstanceId The ID of the Amazon Web Services Verified Access instance.
     * @param ?string $description A description for the Amazon Web Services Verified Access instance.
     * @param list<\Aws\Services\Ec2\Shape\VerifiedAccessTrustProviderCondensed>|null $verifiedAccessTrustProviders
     * @param ?string $creationTime The creation time.
     * @param ?string $lastUpdatedTime The last updated time.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?bool $fipsEnabled Indicates whether support for Federal Information Processing Standards (FIPS) is enabled on
     *        the instance.
     * @param ?VerifiedAccessInstanceCustomSubDomain $cidrEndpointsCustomSubDomain The custom subdomain.
     */
    public function __construct(
        public readonly ?string $verifiedAccessInstanceId = null,
        public readonly ?string $description = null,
        public readonly ?array $verifiedAccessTrustProviders = null,
        public readonly ?string $creationTime = null,
        public readonly ?string $lastUpdatedTime = null,
        public readonly ?array $tags = null,
        public readonly ?bool $fipsEnabled = null,
        public readonly ?VerifiedAccessInstanceCustomSubDomain $cidrEndpointsCustomSubDomain = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessInstance();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDERS = $m[2];
        self::$SCHEMA_CREATION_TIME = $m[3];
        self::$SCHEMA_LAST_UPDATED_TIME = $m[4];
        self::$SCHEMA_TAGS = $m[5];
        self::$SCHEMA_FIPS_ENABLED = $m[6];
        self::$SCHEMA_CIDR_ENDPOINTS_CUSTOM_SUB_DOMAIN = $m[7];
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
        if (isset($this->verifiedAccessInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID, $this->verifiedAccessInstanceId, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->verifiedAccessTrustProviders)) {
            $serializer->serializeList(self::$SCHEMA_VERIFIED_ACCESS_TRUST_PROVIDERS, $this->verifiedAccessTrustProviders, 2);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeString(self::$SCHEMA_CREATION_TIME, $this->creationTime, 3);
        }
        if (isset($this->lastUpdatedTime)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATED_TIME, $this->lastUpdatedTime, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
        if (isset($this->fipsEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_FIPS_ENABLED, $this->fipsEnabled, 6);
        }
        if (isset($this->cidrEndpointsCustomSubDomain)) {
            $serializer->serializeStruct(self::$SCHEMA_CIDR_ENDPOINTS_CUSTOM_SUB_DOMAIN, $this->cidrEndpointsCustomSubDomain, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessInstanceId,
            1 => $this->description,
            2 => $this->verifiedAccessTrustProviders,
            3 => $this->creationTime,
            4 => $this->lastUpdatedTime,
            5 => $this->tags,
            6 => $this->fipsEnabled,
            7 => $this->cidrEndpointsCustomSubDomain,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessInstanceId,
            $this->description,
            $this->verifiedAccessTrustProviders,
            $this->creationTime,
            $this->lastUpdatedTime,
            $this->tags,
            $this->fipsEnabled,
            $this->cidrEndpointsCustomSubDomain
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
