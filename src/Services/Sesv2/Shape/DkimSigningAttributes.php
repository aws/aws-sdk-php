<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * An object that contains configuration for Bring Your Own DKIM (BYODKIM), or, for Easy DKIM
 */
final class DkimSigningAttributes implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#DkimSigningAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DOMAIN_SIGNING_SELECTOR;
    private static Schema $SCHEMA_DOMAIN_SIGNING_PRIVATE_KEY;
    private static Schema $SCHEMA_NEXT_SIGNING_KEY_LENGTH;
    private static Schema $SCHEMA_DOMAIN_SIGNING_ATTRIBUTES_ORIGIN;

    public readonly ?DkimSigningKeyLength $nextSigningKeyLength;
    public readonly ?DkimSigningAttributesOrigin $domainSigningAttributesOrigin;

    /**
     * @param ?string $domainSigningSelector [Bring Your Own DKIM] A string that's used to identify a public key in the DNS
     *        configuration for a domain.
     * @param ?string $domainSigningPrivateKey [Bring Your Own DKIM] A private key that's used to generate a DKIM signature.
     *        The private key must use 1024 or 2048-bit RSA encryption, and must be encoded using base64 encoding.
     * @param ?DkimSigningKeyLength $nextSigningKeyLength [Easy DKIM] The key length of the future DKIM key pair to be
     *        generated. This can be changed at most once per day.
     * @param ?DkimSigningAttributesOrigin $domainSigningAttributesOrigin The attribute to use for configuring DKIM for the
     *        identity depends on the operation: For PutEmailIdentityDkimSigningAttributes: None of the values are allowed -
     * use
     *        the SigningAttributesOrigin parameter instead For CreateEmailIdentity when replicating a parent identity's
     * DKIM
     *        configuration: Allowed values: All values except AWS_SES and EXTERNAL AWS_SES – Configure DKIM for the
     * identity by
     *        using Easy DKIM. EXTERNAL – Configure DKIM for the identity by using Bring Your Own DKIM (BYODKIM). AWS_SES_
     * –
     *        Configure DKIM for the identity by replicating the signing attributes of a parent identity in another Amazon
     * Web
     *        Services Region, using Deterministic Easy-DKIM (DEED). Replace with the Amazon Web Services Region of the
     * parent
     *        identity, in uppercase with each hyphen replaced by an underscore. You can specify any Amazon Web Services
     * Region in
     *        which Amazon SES supports DEED. For example, to replicate from a parent identity in us-east-1, specify
     *        AWS_SES_US_EAST_1. The parent identity must already exist in the specified Amazon Web Services Region and have
     * Easy
     *        DKIM configured.
     */
    public function __construct(
        public readonly ?string $domainSigningSelector = null,
        /** @sensitive */
        public readonly ?string $domainSigningPrivateKey = null,
        DkimSigningKeyLength|string|null $nextSigningKeyLength = null,
        DkimSigningAttributesOrigin|string|null $domainSigningAttributesOrigin = null
    ) {
        $this->nextSigningKeyLength = $nextSigningKeyLength === null || $nextSigningKeyLength instanceof DkimSigningKeyLength ? $nextSigningKeyLength : DkimSigningKeyLength::fromValue($nextSigningKeyLength);
        $this->domainSigningAttributesOrigin = $domainSigningAttributesOrigin === null || $domainSigningAttributesOrigin instanceof DkimSigningAttributesOrigin ? $domainSigningAttributesOrigin : DkimSigningAttributesOrigin::fromValue($domainSigningAttributesOrigin);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dkimSigningAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DOMAIN_SIGNING_SELECTOR = $m[0];
        self::$SCHEMA_DOMAIN_SIGNING_PRIVATE_KEY = $m[1];
        self::$SCHEMA_NEXT_SIGNING_KEY_LENGTH = $m[2];
        self::$SCHEMA_DOMAIN_SIGNING_ATTRIBUTES_ORIGIN = $m[3];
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
        if (isset($this->domainSigningSelector)) {
            $serializer->serializeString(self::$SCHEMA_DOMAIN_SIGNING_SELECTOR, $this->domainSigningSelector, 0);
        }
        if (isset($this->domainSigningPrivateKey)) {
            $serializer->serializeString(self::$SCHEMA_DOMAIN_SIGNING_PRIVATE_KEY, $this->domainSigningPrivateKey, 1);
        }
        if (isset($this->nextSigningKeyLength)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_SIGNING_KEY_LENGTH, $this->nextSigningKeyLength->value, 2);
        }
        if (isset($this->domainSigningAttributesOrigin)) {
            $serializer->serializeString(self::$SCHEMA_DOMAIN_SIGNING_ATTRIBUTES_ORIGIN, $this->domainSigningAttributesOrigin->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->domainSigningSelector,
            1 => $this->domainSigningPrivateKey,
            2 => $this->nextSigningKeyLength,
            3 => $this->domainSigningAttributesOrigin,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->domainSigningSelector,
            $this->domainSigningPrivateKey,
            $this->nextSigningKeyLength,
            $this->domainSigningAttributesOrigin
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
