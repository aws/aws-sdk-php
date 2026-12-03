<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DkimAttributes;
use Aws\Services\Sesv2\Shape\IdentityType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * If the email identity is a domain, this object contains information about the DKIM verification status for the
 * domain. If the email identity is an email address, this object is empty.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateEmailIdentityResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateEmailIdentityResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_FOR_SENDING_STATUS;
    private static Schema $SCHEMA_IDENTITY_TYPE;
    private static Schema $SCHEMA_DKIM_ATTRIBUTES;

    public readonly bool $verifiedForSendingStatus;
    public readonly ?IdentityType $identityType;

    /**
     * @param ?bool $verifiedForSendingStatus Specifies whether or not the identity is verified. You can only send email
     *        from verified email addresses or domains. For more information about verifying identities, see the Amazon
     * Pinpoint
     *        User Guide.
     * @param ?IdentityType $identityType The email identity type. Note: the MANAGED_DOMAIN identity type is not supported.
     * @param ?DkimAttributes $dkimAttributes An object that contains information about the DKIM attributes for the
     *        identity.
     */
    public function __construct(
        ?bool $verifiedForSendingStatus = null,
        IdentityType|string|null $identityType = null,
        public readonly ?DkimAttributes $dkimAttributes = null
    ) {
        $this->verifiedForSendingStatus = $verifiedForSendingStatus ?? false;
        $this->identityType = $identityType === null || $identityType instanceof IdentityType ? $identityType : IdentityType::fromValue($identityType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createEmailIdentityResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_FOR_SENDING_STATUS = $m[0];
        self::$SCHEMA_IDENTITY_TYPE = $m[1];
        self::$SCHEMA_DKIM_ATTRIBUTES = $m[2];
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
        $serializer->serializeBoolean(self::$SCHEMA_VERIFIED_FOR_SENDING_STATUS, $this->verifiedForSendingStatus, 0);
        if (isset($this->identityType)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_TYPE, $this->identityType->value, 1);
        }
        if (isset($this->dkimAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_DKIM_ATTRIBUTES, $this->dkimAttributes, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedForSendingStatus,
            1 => $this->identityType,
            2 => $this->dkimAttributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedForSendingStatus,
            $this->identityType,
            $this->dkimAttributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
