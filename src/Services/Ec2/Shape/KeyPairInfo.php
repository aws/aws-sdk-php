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
 * Describes a key pair.
 */
final class KeyPairInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#KeyPairInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KEY_PAIR_ID;
    private static Schema $SCHEMA_KEY_TYPE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_PUBLIC_KEY;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_KEY_FINGERPRINT;

    public readonly ?KeyType $keyType;

    /**
     * @param ?string $keyPairId The ID of the key pair.
     * @param ?KeyType $keyType The type of key pair.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $publicKey The public key material.
     * @param ?float $createTime If you used Amazon EC2 to create the key pair, this is the date and time when the key was
     *        created, in ISO 8601 date-time format, in the UTC time zone. If you imported an existing key pair to Amazon
     * EC2, this
     *        is the date and time the key was imported, in ISO 8601 date-time format, in the UTC time zone.
     * @param ?string $keyName The name of the key pair.
     * @param ?string $keyFingerprint If you used CreateKeyPair to create the key pair: For RSA key pairs, the key
     *        fingerprint is the SHA-1 digest of the DER encoded private key. For ED25519 key pairs, the key fingerprint is
     * the
     *        base64-encoded SHA-256 digest, which is the default for OpenSSH, starting with OpenSSH 6.8. If you used
     * ImportKeyPair
     *        to provide Amazon Web Services the public key: For RSA key pairs, the key fingerprint is the MD5 public key
     *        fingerprint as specified in section 4 of RFC4716. For ED25519 key pairs, the key fingerprint is the
     * base64-encoded
     *        SHA-256 digest, which is the default for OpenSSH, starting with OpenSSH 6.8.
     */
    public function __construct(
        public readonly ?string $keyPairId = null,
        KeyType|string|null $keyType = null,
        public readonly ?array $tags = null,
        public readonly ?string $publicKey = null,
        public readonly ?float $createTime = null,
        public readonly ?string $keyName = null,
        public readonly ?string $keyFingerprint = null
    ) {
        $this->keyType = $keyType === null || $keyType instanceof KeyType ? $keyType : KeyType::fromValue($keyType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::keyPairInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KEY_PAIR_ID = $m[0];
        self::$SCHEMA_KEY_TYPE = $m[1];
        self::$SCHEMA_TAGS = $m[2];
        self::$SCHEMA_PUBLIC_KEY = $m[3];
        self::$SCHEMA_CREATE_TIME = $m[4];
        self::$SCHEMA_KEY_NAME = $m[5];
        self::$SCHEMA_KEY_FINGERPRINT = $m[6];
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
        if (isset($this->keyType)) {
            $serializer->serializeString(self::$SCHEMA_KEY_TYPE, $this->keyType->value, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
        if (isset($this->publicKey)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_KEY, $this->publicKey, 3);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 4);
        }
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 5);
        }
        if (isset($this->keyFingerprint)) {
            $serializer->serializeString(self::$SCHEMA_KEY_FINGERPRINT, $this->keyFingerprint, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->keyPairId,
            1 => $this->keyType,
            2 => $this->tags,
            3 => $this->publicKey,
            4 => $this->createTime,
            5 => $this->keyName,
            6 => $this->keyFingerprint,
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
            $this->keyType,
            $this->tags,
            $this->publicKey,
            $this->createTime,
            $this->keyName,
            $this->keyFingerprint
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
