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
 * Describes the IAM SAML identity providers used for federated authentication.
 */
final class FederatedAuthentication implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FederatedAuthentication';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SAML_PROVIDER_ARN;
    private static Schema $SCHEMA_SELF_SERVICE_SAML_PROVIDER_ARN;

    /**
     * @param ?string $samlProviderArn The Amazon Resource Name (ARN) of the IAM SAML identity provider.
     * @param ?string $selfServiceSamlProviderArn The Amazon Resource Name (ARN) of the IAM SAML identity provider for the
     *        self-service portal.
     */
    public function __construct(
        public readonly ?string $samlProviderArn = null,
        public readonly ?string $selfServiceSamlProviderArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::federatedAuthentication();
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
        if (isset($this->samlProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_SAML_PROVIDER_ARN, $this->samlProviderArn, 0);
        }
        if (isset($this->selfServiceSamlProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_SELF_SERVICE_SAML_PROVIDER_ARN, $this->selfServiceSamlProviderArn, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->samlProviderArn,
            1 => $this->selfServiceSamlProviderArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->samlProviderArn,
            $this->selfServiceSamlProviderArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
