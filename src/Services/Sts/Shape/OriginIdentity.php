<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Shape;

use Aws\Services\Sts\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * The session's aws:OriginIdentity/Subject, aws:OriginIdentity/SubjectType, aws:OriginIdentity/Issuer and
 * aws:OriginIdentity/FederatedProviderArn keys. A member is absent when the session does not have the key.
 */
final class OriginIdentity implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#OriginIdentity';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_SUBJECT_TYPE;
    private static Schema $SCHEMA_ISSUER;
    private static Schema $SCHEMA_FEDERATED_PROVIDER_ARN;

    /**
     * @param ?string $subject The value of the aws:OriginIdentity/Subject key: the end user's identifier, taken from the
     *        token claim that the context provider maps as the subject.
     * @param ?string $subjectType The value of the aws:OriginIdentity/SubjectType key, which indicates whether the end user
     *        is a person (user) or a non-human caller such as an application or service (workload).
     * @param ?string $issuer The value of the aws:OriginIdentity/Issuer key. For AssumeRoleWithWebIdentity, this is the iss
     *        claim of the token without the https:// prefix. For AssumeRoleWithSAML, this is a hash of the key that signed
     * the
     *        SAML assertion, not the Issuer element of the assertion.
     * @param ?string $federatedProviderArn The value of the aws:OriginIdentity/FederatedProviderArn key: the ARN of the IAM
     *        identity provider that the request federated through.
     */
    public function __construct(
        /** @sensitive */
        public readonly ?string $subject = null,
        /** @sensitive */
        public readonly ?string $subjectType = null,
        /** @sensitive */
        public readonly ?string $issuer = null,
        public readonly ?string $federatedProviderArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::originIdentity();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBJECT = $m[0];
        self::$SCHEMA_SUBJECT_TYPE = $m[1];
        self::$SCHEMA_ISSUER = $m[2];
        self::$SCHEMA_FEDERATED_PROVIDER_ARN = $m[3];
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
        if (isset($this->subject)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 0);
        }
        if (isset($this->subjectType)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT_TYPE, $this->subjectType, 1);
        }
        if (isset($this->issuer)) {
            $serializer->serializeString(self::$SCHEMA_ISSUER, $this->issuer, 2);
        }
        if (isset($this->federatedProviderArn)) {
            $serializer->serializeString(self::$SCHEMA_FEDERATED_PROVIDER_ARN, $this->federatedProviderArn, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subject,
            1 => $this->subjectType,
            2 => $this->issuer,
            3 => $this->federatedProviderArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subject,
            $this->subjectType,
            $this->issuer,
            $this->federatedProviderArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
