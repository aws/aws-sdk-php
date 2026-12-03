<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Aws\Services\Iam\Shape\ContextProvider;
use Aws\Services\Iam\Shape\assertionEncryptionModeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful GetSAMLProvider request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetSAMLProviderResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetSAMLProviderResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SAML_PROVIDER_UUID;
    private static Schema $SCHEMA_SAML_METADATA_DOCUMENT;
    private static Schema $SCHEMA_CONTEXT_PROVIDER;
    private static Schema $SCHEMA_SAML_KEY_HASHES;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_VALID_UNTIL;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_ASSERTION_ENCRYPTION_MODE;
    private static Schema $SCHEMA_PRIVATE_KEY_LIST;
    private static Schema $SCHEMA_IDENTITY_CENTER_INSTANCE_ARN;
    private static Schema $SCHEMA_IDENTITY_STORE_ARN;

    public readonly ?assertionEncryptionModeType $assertionEncryptionMode;

    /**
     * @param ?string $sAMLProviderUUID The unique identifier assigned to the SAML provider.
     * @param ?string $sAMLMetadataDocument The XML metadata document that includes information about an identity provider.
     * @param ?ContextProvider $contextProvider The trusted identity propagation context provider configuration associated
     *        with the SAML provider. For more information, see ContextProvider. This element is returned only when a
     * trusted
     *        identity propagation context provider is configured for the SAML provider.
     * @param list<\Aws\Services\Iam\Shape\SAMLKeyHashEntry>|null $sAMLKeyHashes
     * @param ?float $createDate The date and time when the SAML provider was created.
     * @param ?float $validUntil The expiration date and time for the SAML provider.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     * @param ?assertionEncryptionModeType $assertionEncryptionMode Specifies the encryption setting for the SAML provider.
     * @param list<\Aws\Services\Iam\Shape\SAMLPrivateKey>|null $privateKeyList
     * @param ?string $identityCenterInstanceArn The Amazon Resource Name (ARN) of the IAM Identity Center instance
     *        associated with the SAML provider. For the format, see InstanceMetadata in the IAM Identity Center API
     * Reference.
     *        This element is returned only when an IAM Identity Center instance is associated with the SAML provider.
     * @param ?string $identityStoreArn The Amazon Resource Name (ARN) of the identity store that is resolved from the
     *        associated IAM Identity Center instance. For the format, see InstanceMetadata in the IAM Identity Center API
     *        Reference. This element is returned only when an IAM Identity Center instance is associated with the SAML
     * provider.
     */
    public function __construct(
        public readonly ?string $sAMLProviderUUID = null,
        public readonly ?string $sAMLMetadataDocument = null,
        public readonly ?ContextProvider $contextProvider = null,
        public readonly ?array $sAMLKeyHashes = null,
        public readonly ?float $createDate = null,
        public readonly ?float $validUntil = null,
        public readonly ?array $tags = null,
        assertionEncryptionModeType|string|null $assertionEncryptionMode = null,
        public readonly ?array $privateKeyList = null,
        public readonly ?string $identityCenterInstanceArn = null,
        public readonly ?string $identityStoreArn = null
    ) {
        $this->assertionEncryptionMode = $assertionEncryptionMode === null || $assertionEncryptionMode instanceof assertionEncryptionModeType ? $assertionEncryptionMode : assertionEncryptionModeType::fromValue($assertionEncryptionMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getSAMLProviderResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SAML_PROVIDER_UUID = $m[0];
        self::$SCHEMA_SAML_METADATA_DOCUMENT = $m[1];
        self::$SCHEMA_CONTEXT_PROVIDER = $m[2];
        self::$SCHEMA_SAML_KEY_HASHES = $m[3];
        self::$SCHEMA_CREATE_DATE = $m[4];
        self::$SCHEMA_VALID_UNTIL = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_ASSERTION_ENCRYPTION_MODE = $m[7];
        self::$SCHEMA_PRIVATE_KEY_LIST = $m[8];
        self::$SCHEMA_IDENTITY_CENTER_INSTANCE_ARN = $m[9];
        self::$SCHEMA_IDENTITY_STORE_ARN = $m[10];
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
        if (isset($this->sAMLProviderUUID)) {
            $serializer->serializeString(self::$SCHEMA_SAML_PROVIDER_UUID, $this->sAMLProviderUUID, 0);
        }
        if (isset($this->sAMLMetadataDocument)) {
            $serializer->serializeString(self::$SCHEMA_SAML_METADATA_DOCUMENT, $this->sAMLMetadataDocument, 1);
        }
        if (isset($this->contextProvider)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTEXT_PROVIDER, $this->contextProvider, 2);
        }
        if (isset($this->sAMLKeyHashes)) {
            $serializer->serializeList(self::$SCHEMA_SAML_KEY_HASHES, $this->sAMLKeyHashes, 3);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 4);
        }
        if (isset($this->validUntil)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_UNTIL, $this->validUntil, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->assertionEncryptionMode)) {
            $serializer->serializeString(self::$SCHEMA_ASSERTION_ENCRYPTION_MODE, $this->assertionEncryptionMode->value, 7);
        }
        if (isset($this->privateKeyList)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_KEY_LIST, $this->privateKeyList, 8);
        }
        if (isset($this->identityCenterInstanceArn)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_CENTER_INSTANCE_ARN, $this->identityCenterInstanceArn, 9);
        }
        if (isset($this->identityStoreArn)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_STORE_ARN, $this->identityStoreArn, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sAMLProviderUUID,
            1 => $this->sAMLMetadataDocument,
            2 => $this->contextProvider,
            3 => $this->sAMLKeyHashes,
            4 => $this->createDate,
            5 => $this->validUntil,
            6 => $this->tags,
            7 => $this->assertionEncryptionMode,
            8 => $this->privateKeyList,
            9 => $this->identityCenterInstanceArn,
            10 => $this->identityStoreArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sAMLProviderUUID,
            $this->sAMLMetadataDocument,
            $this->contextProvider,
            $this->sAMLKeyHashes,
            $this->createDate,
            $this->validUntil,
            $this->tags,
            $this->assertionEncryptionMode,
            $this->privateKeyList,
            $this->identityCenterInstanceArn,
            $this->identityStoreArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
