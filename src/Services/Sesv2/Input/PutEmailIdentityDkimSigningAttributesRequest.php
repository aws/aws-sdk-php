<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DkimSigningAttributes;
use Aws\Services\Sesv2\Shape\DkimSigningAttributesOrigin;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * A request to change the DKIM attributes for an email identity.
 */
final class PutEmailIdentityDkimSigningAttributesRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_IDENTITY;
    private static Schema $SCHEMA_SIGNING_ATTRIBUTES_ORIGIN;
    private static Schema $SCHEMA_SIGNING_ATTRIBUTES;

    public readonly ?DkimSigningAttributesOrigin $signingAttributesOrigin;

    /**
     * @param ?string $emailIdentity The email identity.
     * @param ?DkimSigningAttributesOrigin $signingAttributesOrigin The method to use to configure DKIM for the identity.
     *        There are the following possible values: AWS_SES – Configure DKIM for the identity by using Easy DKIM.
     * EXTERNAL –
     *        Configure DKIM for the identity by using Bring Your Own DKIM (BYODKIM).
     * @param ?DkimSigningAttributes $signingAttributes An object that contains information about the private key and
     *        selector that you want to use to configure DKIM for the identity for Bring Your Own DKIM (BYODKIM) for the
     * identity,
     *        or, configures the key length to be used for Easy DKIM.
     */
    public function __construct(
        public readonly ?string $emailIdentity = null,
        DkimSigningAttributesOrigin|string|null $signingAttributesOrigin = null,
        public readonly ?DkimSigningAttributes $signingAttributes = null
    ) {
        $this->signingAttributesOrigin = $signingAttributesOrigin === null || $signingAttributesOrigin instanceof DkimSigningAttributesOrigin ? $signingAttributesOrigin : DkimSigningAttributesOrigin::fromValue($signingAttributesOrigin);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putEmailIdentityDkimSigningAttributesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_IDENTITY = $m[0];
        self::$SCHEMA_SIGNING_ATTRIBUTES_ORIGIN = $m[1];
        self::$SCHEMA_SIGNING_ATTRIBUTES = $m[2];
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
        if (isset($this->emailIdentity)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_IDENTITY, $this->emailIdentity, 0);
        }
        if (isset($this->signingAttributesOrigin)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_ATTRIBUTES_ORIGIN, $this->signingAttributesOrigin->value, 1);
        }
        if (isset($this->signingAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_SIGNING_ATTRIBUTES, $this->signingAttributes, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->emailIdentity,
            1 => $this->signingAttributesOrigin,
            2 => $this->signingAttributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->emailIdentity,
            $this->signingAttributesOrigin,
            $this->signingAttributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
