<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DkimSigningAttributes;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * A request to begin the verification process for an email identity (an email address or domain).
 */
final class CreateEmailIdentityRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateEmailIdentityRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_IDENTITY;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_DKIM_SIGNING_ATTRIBUTES;
    private static Schema $SCHEMA_CONFIGURATION_SET_NAME;

    /**
     * @param ?string $emailIdentity The email address or domain to verify.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     * @param ?DkimSigningAttributes $dkimSigningAttributes If your request includes this object, Amazon SES configures the
     *        identity to use Bring Your Own DKIM (BYODKIM) for DKIM authentication purposes, or, configures the key length
     * to be
     *        used for Easy DKIM. You can only specify this object if the email identity is a domain, as opposed to an
     * address.
     * @param ?string $configurationSetName The configuration set to use by default when sending from this identity. Note
     *        that any configuration set defined in the email sending request takes precedence.
     */
    public function __construct(
        public readonly ?string $emailIdentity = null,
        public readonly ?array $tags = null,
        public readonly ?DkimSigningAttributes $dkimSigningAttributes = null,
        public readonly ?string $configurationSetName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createEmailIdentityRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_IDENTITY = $m[0];
        self::$SCHEMA_TAGS = $m[1];
        self::$SCHEMA_DKIM_SIGNING_ATTRIBUTES = $m[2];
        self::$SCHEMA_CONFIGURATION_SET_NAME = $m[3];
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
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 1);
        }
        if (isset($this->dkimSigningAttributes)) {
            $serializer->serializeStruct(self::$SCHEMA_DKIM_SIGNING_ATTRIBUTES, $this->dkimSigningAttributes, 2);
        }
        if (isset($this->configurationSetName)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_SET_NAME, $this->configurationSetName, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->emailIdentity,
            1 => $this->tags,
            2 => $this->dkimSigningAttributes,
            3 => $this->configurationSetName,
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
            $this->tags,
            $this->dkimSigningAttributes,
            $this->configurationSetName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
