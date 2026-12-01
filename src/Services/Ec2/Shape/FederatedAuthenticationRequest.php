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
 * The IAM SAML identity provider used for federated authentication.
 */
final class FederatedAuthenticationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FederatedAuthenticationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SAML_PROVIDER_ARN;
    private static Schema $SCHEMA_SELF_SERVICE_SAML_PROVIDER_ARN;

    /**
     * @param ?string $sAMLProviderArn The Amazon Resource Name (ARN) of the IAM SAML identity provider.
     * @param ?string $selfServiceSAMLProviderArn The Amazon Resource Name (ARN) of the IAM SAML identity provider for the
     *        self-service portal.
     */
    public function __construct(
        public readonly ?string $sAMLProviderArn = null,
        public readonly ?string $selfServiceSAMLProviderArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::federatedAuthenticationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SAML_PROVIDER_ARN = $m[0];
        self::$SCHEMA_SELF_SERVICE_SAML_PROVIDER_ARN = $m[1];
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
        if (isset($this->sAMLProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_SAML_PROVIDER_ARN, $this->sAMLProviderArn, 0);
        }
        if (isset($this->selfServiceSAMLProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_SELF_SERVICE_SAML_PROVIDER_ARN, $this->selfServiceSAMLProviderArn, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sAMLProviderArn,
            1 => $this->selfServiceSAMLProviderArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sAMLProviderArn,
            $this->selfServiceSAMLProviderArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
