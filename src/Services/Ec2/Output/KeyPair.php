<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes a key pair.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class KeyPair implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#KeyPair';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KEY_PAIR_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_KEY_FINGERPRINT;
    private static Schema $SCHEMA_KEY_MATERIAL;

    /**
     * @param ?string $keyPairId The ID of the key pair.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $keyName The name of the key pair.
     * @param ?string $keyFingerprint For RSA key pairs, the key fingerprint is the SHA-1 digest of the DER encoded private
     *        key. For ED25519 key pairs, the key fingerprint is the base64-encoded SHA-256 digest, which is the default for
     *        OpenSSH, starting with OpenSSH 6.8.
     * @param ?string $keyMaterial An unencrypted PEM encoded RSA or ED25519 private key.
     */
    public function __construct(
        public readonly ?string $keyPairId = null,
        public readonly ?array $tags = null,
        public readonly ?string $keyName = null,
        public readonly ?string $keyFingerprint = null,
        /** @sensitive */
        public readonly ?string $keyMaterial = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::keyPair();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KEY_PAIR_ID = $m[0];
        self::$SCHEMA_TAGS = $m[1];
        self::$SCHEMA_KEY_NAME = $m[2];
        self::$SCHEMA_KEY_FINGERPRINT = $m[3];
        self::$SCHEMA_KEY_MATERIAL = $m[4];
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
        if (isset($this->keyPairId)) {
            $serializer->serializeString(self::$SCHEMA_KEY_PAIR_ID, $this->keyPairId, 0);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 1);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 2);
        }
        if (isset($this->keyFingerprint)) {
            $serializer->serializeString(self::$SCHEMA_KEY_FINGERPRINT, $this->keyFingerprint, 3);
        }
        if (isset($this->keyMaterial)) {
            $serializer->serializeString(self::$SCHEMA_KEY_MATERIAL, $this->keyMaterial, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->keyPairId,
            1 => $this->tags,
            2 => $this->keyName,
            3 => $this->keyFingerprint,
            4 => $this->keyMaterial,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->keyPairId,
            $this->tags,
            $this->keyName,
            $this->keyFingerprint,
            $this->keyMaterial
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
