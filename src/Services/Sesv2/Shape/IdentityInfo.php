<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Information about an email identity.
 */
final class IdentityInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#IdentityInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SENDING_ENABLED;
    private static Schema $SCHEMA_IDENTITY_TYPE;
    private static Schema $SCHEMA_IDENTITY_NAME;
    private static Schema $SCHEMA_VERIFICATION_STATUS;

    public readonly bool $sendingEnabled;
    public readonly ?IdentityType $identityType;
    public readonly ?VerificationStatus $verificationStatus;

    /**
     * @param ?bool $sendingEnabled Indicates whether or not you can send email from the identity. An identity is an email
     *        address or domain that you send email from. Before you can send email from an identity, you have to demostrate
     * that
     *        you own the identity, and that you authorize Amazon SES to send email from that identity.
     * @param ?IdentityType $identityType The email identity type. Note: the MANAGED_DOMAIN type is not supported for email
     *        identity types.
     * @param ?string $identityName The address or domain of the identity.
     * @param ?VerificationStatus $verificationStatus The verification status of the identity. The status can be one of the
     *        following: PENDING – The verification process was initiated, but Amazon SES hasn't yet been able to verify
     * the
     *        identity. SUCCESS – The verification process completed successfully. FAILED – The verification process
     * failed.
     *        TEMPORARY_FAILURE – A temporary issue is preventing Amazon SES from determining the verification status of
     * the
     *        identity. NOT_STARTED – The verification process hasn't been initiated for the identity.
     */
    public function __construct(
        ?bool $sendingEnabled = null,
        IdentityType|string|null $identityType = null,
        public readonly ?string $identityName = null,
        VerificationStatus|string|null $verificationStatus = null
    ) {
        $this->sendingEnabled = $sendingEnabled ?? false;
        $this->identityType = $identityType === null || $identityType instanceof IdentityType ? $identityType : IdentityType::fromValue($identityType);
        $this->verificationStatus = $verificationStatus === null || $verificationStatus instanceof VerificationStatus ? $verificationStatus : VerificationStatus::fromValue($verificationStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::identityInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SENDING_ENABLED = $m[0];
        self::$SCHEMA_IDENTITY_TYPE = $m[1];
        self::$SCHEMA_IDENTITY_NAME = $m[2];
        self::$SCHEMA_VERIFICATION_STATUS = $m[3];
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
        $serializer->serializeBoolean(self::$SCHEMA_SENDING_ENABLED, $this->sendingEnabled, 0);
        if (isset($this->identityType)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_TYPE, $this->identityType->value, 1);
        }
        if (isset($this->identityName)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_NAME, $this->identityName, 2);
        }
        if (isset($this->verificationStatus)) {
            $serializer->serializeString(self::$SCHEMA_VERIFICATION_STATUS, $this->verificationStatus->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sendingEnabled,
            1 => $this->identityType,
            2 => $this->identityName,
            3 => $this->verificationStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sendingEnabled,
            $this->identityType,
            $this->identityName,
            $this->verificationStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
